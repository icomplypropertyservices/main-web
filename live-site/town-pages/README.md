# Keyword x town pages

These bring back 1,045,678 addresses such as `/pages/keywords/fire-alarm-installer/burnley`.
They were made on request until October, then answered "410 page removed".

An address with no page goes to the nearest real page (that keyword, its service, or all services), never an error.

- `town.mjs` makes a page with the October code. Each page is kept on Netlify's servers after the first visit.
- `publish.mjs` keeps every file on the live site, adds this, and tests a private draft first.
- Push `town-pages-draft` to make and test a draft. Push `town-pages-live` to publish it if it passes.
- **Cost:** crawling these pages used up the Netlify credits in October. Watch usage for the first few days.
- Undo: publish the previous release in Netlify.
