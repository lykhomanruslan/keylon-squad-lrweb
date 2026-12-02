<h1 align="center">KEYLON SQUAD · LRWeb</h1>
<p align="center"><strong>Counter-Strike community portal powered by Levels Ranks Web</strong></p>
<p align="center">Server browser · Player rankings · Profiles · Community moderation</p>

![KEYLON SQUAD LRWeb homepage with player rankings and server status](docs/homepage.png)

This edition of the KEYLON SQUAD website brings the community's Counter-Strike servers, player stats, and moderation tools into one portal. It pairs the LRWeb engine with the original Rich theme and KEYLON SQUAD artwork.

## Explore the portal

| Area | What it shows |
| --- | --- |
| [Server browser](app/modules/module_block_main_monitoring_rating/) | Server listings and activity, alongside [project stats](app/modules/module_block_main_stats/). |
| [Player rankings](app/modules/module_page_toppoints/) and [profiles](app/modules/module_page_profiles/) | Leaderboards, Steam-linked player cards, and detailed performance stats. |
| [Bans](app/modules/module_page_bans/) and [communication restrictions](app/modules/module_page_comms/) | Public moderation records powered by SourceBans. |
| [Premium privileges](app/modules/module_block_price/) and [account area](app/modules/module_page_lk_impulse/) | Server perks and account balances. |

## Project layout

- [Modules](app/modules/) contain the homepage widgets, player pages, and community tools.
- [Rich theme](app/templates/rich/) contains the page layout, styles, and scripts.
- [Shared assets](storage/assets/) include the CSS, JavaScript, and libraries used across the portal.

Built on **Levels Ranks Web 0.2.28** using PHP and a MySQL-compatible database. The LRWeb entry point credits Anastasia Sidak.

The LRWeb source identifies its license as [GNU GPL v3](COPYING).

## Related project

Explore the other portal design in [KEYLON SQUAD · Frontend Demo](https://github.com/lykhomanruslan/keylon-squad-frontend).
