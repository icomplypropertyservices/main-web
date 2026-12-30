# The live iComply site and this repo

**Do not deploy this repo to icomplypropertyservices.co.uk yet.** The live site is newer than the code here.

## Where things stand (30 December 2026)
- This repo holds the PHP generator that built the site up to 28 October 2026.
- From November the live site was built somewhere else as ready-made pages and uploaded straight to Netlify. The last upload was on 10 December 2026 (deploy `6b1a7e945a7948d4c5421518`).
- That later page generator is not in any of our GitHub repos. Some of the December scripts and plans are, in separate private repos.
- `paths-2026-12-05.json` lists all 54,572 files that were live on 5 December.

## What is live, by section
| Section | Files |
|---|---|
| `/pages/manufacturers` | 13,827 |
| `/pages/services` | 7,134 |
| `/pages/jobs` | 5,858 |
| `/pages/keywords` | 2,435 |
| `/pages/barriers` | 1,260 |
| `/pages/aov` | 1,183 |
| `/assets/` | 956 |
| `/pages/emergency-lighting` | 638 |
| `/pages/fire-alarms` | 638 |
| `/pages/fire-doors` | 638 |
| `/pages/dry-risers` | 628 |
| `/pages/evacuation-alerts` | 628 |
| `/pages/fire-compartmentation` | 628 |
| `/pages/fire-extinguishers` | 628 |
| `/pages/fire-risk-assessments` | 628 |
| `/pages/fire-signage` | 628 |
| `/pages/fire-stopping` | 628 |
| `/pages/fire-suppression` | 628 |
| `/pages/kitchen-fire-suppression` | 628 |
| `/pages/smoke-co-alarms` | 628 |
| `/pages/sprinkler-systems` | 628 |
| `/pages/aov-air-handling` | 399 |
| `/pages/access-control` | 269 |
| `/pages/asbestos-survey` | 269 |
| `/pages/bathrooms` | 269 |

## Where the later work is
| Repo | What it holds |
|---|---|
| `icomply-main-restore-2026-12-03` | Scripts that restored the older pages on 3 December, and the sitemaps |
| `icomply-new-families-2026-12-05` | Plan and generator for new service families (check its `release/daily-upgrade-2026-12-09` branch) |
| `icomply-aov-upgrade-2026-12-03` | AOV page upgrades |
| `icomply-education-2026-12-05`, `icomply-downloads-2026-12-05` | Plans for the education and downloads centres |
| `icomply-gas-asd-2026-12-05`, `icomply-nurse-call-2026-12-05`, `icomply-temp-power-2026-12-05` | Plans and data for those sections |
| `icomply-ops`, `site/*` branches | Fire, AOV, Barrier & Gate, nurse call, shop and building services sites |

Those repos are private and this one is public, so their contents are listed here and not copied.

## To make this repo match the live site
1. Copy the 54,572 live files into `live-site/files/`, from the Netlify deploy or from the live site.
2. Get `_redirects`, `_headers` and `netlify.toml` from the Netlify deploy. They cannot be read from the public site.
3. Put `data-netlify="true"` and `netlify-honeypot="bot-field"` back on the forms in any page copied from the public site. Netlify removes them when it serves a page, and without them the quote forms stop working.
4. Compare the file list with `paths-2026-12-05.json`. Nothing on that list should be missing.
5. Point the build at those files, test on a preview, then turn the push trigger back on in `.github/workflows/netlify-deploy.yml`.

Nothing has been deleted: the October generator is unchanged in `website/`.
