// Společná data pro všechny články v src/aktuality/*.md
export default {
  layout: "article.njk",
  permalink: (data) => `/aktuality/${data.page.fileSlug}/`,
  eleventyComputed: {
    description: (data) =>
      data.description || data.perex || `${data.title} – aktuality ZŠ Podbělohorská`,
  },
};
