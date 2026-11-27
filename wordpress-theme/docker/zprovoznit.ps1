# Zprovozní lokální WordPress s šablonou a obsahem webu ZŠ Podbělohorská.
#
#   .\zprovoznit.ps1          – spustí (a při prvním spuštění nainstaluje) WordPress
#   .\zprovoznit.ps1 -Reset   – smaže databázi i soubory WordPressu a nainstaluje vše znovu
#
# Potřebuje: Docker Desktop (běžící). Web: http://localhost:8090  Administrace: http://localhost:8090/wp-admin/

param([switch]$Reset)

# Pozn.: docker píše stavové hlášky na stderr – u externích příkazů proto kontrolujeme
# jen návratový kód ($LASTEXITCODE), ne chybový výstup (PowerShell 5.1 by jinak skončil).
$ErrorActionPreference = 'Continue'
Set-Location -Path $PSScriptRoot
$Url = 'http://localhost:8090'
$PasswordFile = Join-Path $PSScriptRoot '.admin-heslo.txt'
$ErrFile = Join-Path $env:TEMP 'skola-wp-cli.err'

function Invoke-Wp {
    # WP-CLI v kontejneru (--no-deps: bez stavových hlášek o databázi); vrací jen standardní výstup
    $out = & docker compose run --rm -T --no-deps cli wp @args 2>$ErrFile
    if ($LASTEXITCODE -ne 0) {
        $err = if (Test-Path $ErrFile) { Get-Content $ErrFile -Raw } else { '' }
        throw "wp $($args -join ' ') selhalo:`n$err"
    }
    return $out
}

function Test-Wp {
    # true/false podle návratového kódu WP-CLI příkazu
    & docker compose run --rm -T --no-deps cli wp @args 2>$ErrFile | Out-Null
    return ($LASTEXITCODE -eq 0)
}

function Get-PageId([string]$slug) {
    $id = & docker compose run --rm -T --no-deps cli wp post list --post_type=page --name=$slug --field=ID 2>$ErrFile
    if ($LASTEXITCODE -eq 0 -and $id) { return "$($id | Select-Object -First 1)".Trim() }
    return $null
}

if ($Reset) {
    Write-Host '==> Mažu předchozí instalaci (databáze i soubory WordPressu)…'
    docker compose down -v | Out-Null
    if (Test-Path $PasswordFile) { Remove-Item $PasswordFile }
}

Write-Host '==> Spouštím databázi a WordPress (první spuštění stahuje obrazy, chvíli trvá)…'
docker compose up -d db wordpress
if ($LASTEXITCODE -ne 0) { throw 'docker compose up selhalo – běží Docker Desktop?' }

Write-Host '==> Čekám, až WordPress odpoví…'
$ready = $false
for ($i = 0; $i -lt 90; $i++) {
    try {
        # přesměrování na /wp-admin/install.php se následuje → 200 = WordPress běží
        Invoke-WebRequest -UseBasicParsing -Uri $Url -TimeoutSec 5 | Out-Null
        $ready = $true; break
    } catch {
        if ($_.Exception.Response) { $ready = $true; break }  # i chybová odpověď znamená, že server běží
    }
    Start-Sleep -Seconds 2
}
if (-not $ready) { throw "WordPress na $Url neodpovídá ani po 3 minutách." }

$installed = Test-Wp core is-installed

if (-not $installed) {
    Write-Host '==> Instaluji WordPress…'
    $chars = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789'.ToCharArray()
    $password = -join (1..20 | ForEach-Object { $chars | Get-Random })
    Invoke-Wp core install "--url=$Url" '--title=ZŠ Podbělohorská' '--admin_user=admin' "--admin_password=$password" '--admin_email=admin@skola.test' '--skip-email' | Out-Null
    "Lokální WordPress (jen pro tento počítač)`r`nAdministrace: $Url/wp-admin/`r`nUživatel: admin`r`nHeslo: $password" | Set-Content -Path $PasswordFile -Encoding UTF8

    Write-Host '==> Čeština, časové pásmo, trvalé odkazy…'
    try { Invoke-Wp language core install cs_CZ --activate | Out-Null } catch { Write-Warning 'Češtinu se nepodařilo stáhnout – WordPress zůstane anglicky.' }
    Invoke-Wp option update timezone_string 'Europe/Prague' | Out-Null
    Invoke-Wp option update date_format 'j. n. Y' | Out-Null
    Invoke-Wp option update blogdescription 'Základní škola Praha 5 - Smíchov' | Out-Null
    Invoke-Wp rewrite structure '/%postname%/' | Out-Null
    Invoke-Wp rewrite flush --hard | Out-Null

    Write-Host '==> Aktivuji šablonu Podbělohorská…'
    Invoke-Wp theme activate podbelohorska | Out-Null

    Write-Host '==> Importuji obsah (stránky, aktuality, menu)…'
    Test-Wp post delete 1 2 --force | Out-Null   # ukázkový příspěvek a stránka (pokud existují)
    Invoke-Wp plugin install wordpress-importer --activate | Out-Null
    Invoke-Wp import /import/obsah.xml --authors=create | Out-Null
    Invoke-Wp plugin deactivate wordpress-importer | Out-Null

    Write-Host '==> Úvodní stránka, stránka aktualit a menu…'
    $front = Get-PageId 'uvod'
    $posts = Get-PageId 'aktuality'
    if ($front) { Invoke-Wp option update show_on_front page | Out-Null; Invoke-Wp option update page_on_front $front | Out-Null }
    if ($posts) { Invoke-Wp option update page_for_posts $posts | Out-Null }

    $menus = Invoke-Wp menu list '--fields=term_id,name' '--format=csv' | Select-Object -Skip 1
    foreach ($line in $menus) {
        $parts = "$line".Split(',', 2)
        if ($parts.Count -lt 2) { continue }
        $menuId = $parts[0].Trim(); $name = $parts[1].Trim('"', ' ')
        if ($name -match 'Hlavn') { Invoke-Wp menu location assign $menuId primary | Out-Null }
        elseif ($name -match 'Pati') { Invoke-Wp menu location assign $menuId footer | Out-Null }
    }
    Invoke-Wp rewrite flush --hard | Out-Null
} else {
    Write-Host '==> WordPress už je nainstalovaný.'
}

# Při každém spuštění: nejnovější WordPress a překlady, žádné nepoužívané pluginy
# (šablona žádný plugin nepotřebuje – méně kódu = menší riziko).
Write-Host '==> Kontroluji aktualizace WordPressu…'
Invoke-Wp core update | Out-Null
Invoke-Wp core update-db | Out-Null
Test-Wp language core update | Out-Null
Test-Wp plugin delete akismet hello wordpress-importer | Out-Null
$version = "$(Invoke-Wp core version)".Trim()
Write-Host "    WordPress $version, pluginy: žádné"

Write-Host ''
Write-Host "Hotovo. Web:            $Url/"
Write-Host "        Administrace:   $Url/wp-admin/"
Write-Host "        Přihlašovací údaje: $PasswordFile"
Write-Host '        Zastavení:      docker compose stop   (v této složce)'
