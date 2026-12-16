# Search indexing is CLOSED until the production domain

- The site currently lives on the staging subdomain (fond.4bstudio.com.ua). **All** pages must stay closed from search engines: the whole subdomain, the existing pages (home, print, submit, fashion, partnerships, faq, privacy, cookie, terms, admin) and every page created later.
- Mechanism (do not bypass): `config('seo.allow_indexing')` (env `SITE_ALLOW_INDEXING`, default `false`) drives
  - `App\Http\Middleware\BlockSearchIndexing` (web group): `X-Robots-Tag: noindex, nofollow, noarchive` on every response;
  - `<meta name="robots" content="noindex…">` in `components/layout.blade.php`;
  - dynamic `/robots.txt` route (`Disallow: /` while closed). There must be no static `public/robots.txt`.
- New pages must use the shared layout / web middleware group so they inherit this. Never add `index`/`follow` meta, sitemaps, or per-page overrides that open a page.
- Indexing is opened ONLY after the move to the final domain, on the user's explicit instruction, by setting `SITE_ALLOW_INDEXING=true` in the production `.env`.
