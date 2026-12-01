# Changelog

All notable changes to this project are documented in this file.

## [1.12.1](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.12.1) - 2026-12-01

- Updated guzzlehttp/guzzle from 7.16.1 to 7.17.0 ([`1b8c6be`](https://github.com/VerifiedJoseph/vigilant/commit/1b8c6be231288b0f79b2afbf27c8ab8a7c7e0a0c))
- Updated symfony/yaml from 7.4.23 to 7.4.24 ([`e9a014f`](https://github.com/VerifiedJoseph/vigilant/commit/e9a014f8a8955a3c3329478966881769244d4069))
- Dockerfile: Updated alpine from 3.24.3 to 3.24.4 ([`2949e62`](https://github.com/VerifiedJoseph/vigilant/commit/2949e627511cff96428e81a6d0cb732a9b4ac6b7))
- Dockerfile: Updated composer from 2.10.3 to 2.11.2 ([`16e10ee`](https://github.com/VerifiedJoseph/vigilant/commit/16e10ee912fbc2261882b57bfc9a0e2689070e65))

## [1.12.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.12.0) - 2026-11-16

- Rewrote sending notifications ([`5faa4b6`](https://github.com/VerifiedJoseph/vigilant/commit/5faa4b6b77d3e6c1245545f3f7f3f0a9b5dc32c5))
- Removed support for ntfy username and password authentication.
- Removed verifiedjoseph/gotify-api-php dependency
- Removed verifiedjoseph/ntfy-php-library dependency 
- Updated symfony/yaml from 7.4.22 to 7.4.23 ([`93a53c9`](https://github.com/VerifiedJoseph/vigilant/commit/93a53c9d54278485eeabb2eb04786a227e3fcd76))
- Updated guzzlehttp/guzzle from 7.16.0 to 7.16.1 ([`7b25d43`](https://github.com/VerifiedJoseph/vigilant/commit/7b25d437ed52a92ec764a6bb7abed1b369333d43))

## [1.11.2](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.11.2) - 2026-11-02

- Reworked HTTP exception handling ([`b979409`](https://github.com/VerifiedJoseph/vigilant/commit/b9794098852923d938f5d73f85fb5d3cb29aafdf))
- Migrated documentation site to Zensical ([`a2ae789`](https://github.com/VerifiedJoseph/vigilant/commit/a2ae789436cb5e18794cfcd6d1ec90210f134528))
- Updated guzzlehttp/guzzle from 7.15.5 to 7.16.0 ([`de71bda`](https://github.com/VerifiedJoseph/vigilant/commit/de71bda993f188b6e29515051669d307f6f6369a))
- Updated symfony/yaml from 7.4.21 to 7.4.22 ([`8f85b28`](https://github.com/VerifiedJoseph/vigilant/commit/8f85b28164002ac392951f113998eaae878102bd))
- Updated php-feed-io/feed-io from 6.4.1 to 6.5.0 ([`2ece382`](https://github.com/VerifiedJoseph/vigilant/commit/2ece382b339268f6e7edc44957eaf4f66c25c5ea))

## [1.11.1](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.11.1) - 2026-10-22

- Updated guzzlehttp/guzzle from 7.15.2 to 7.15.5 ([`ba80b0f`](https://github.com/VerifiedJoseph/vigilant/commit/ba80b0fa0c9247e23795ea7fdbd4892c4996fccb))
- Updated symfony/yaml from 7.4.12 to 7.4.21 ([`1cb53ae`](https://github.com/VerifiedJoseph/vigilant/commit/1cb53aed68ee493b4db98ba8508294601dc334d8), [`b90120d`](https://github.com/VerifiedJoseph/vigilant/commit/b90120dbc6839f3ecd27a3a86c83bf2db6915773))
- Updated verifiedjoseph/ntfy-php-library from 4.8.1 to 4.8.2 ([`a848865`](https://github.com/VerifiedJoseph/vigilant/commit/a84886517c78d131bf232f4c344d3db5022f93bb))
- Dockerfile: Updated alpine from 3.24.1 to 3.24.3 ([`ce11221`](https://github.com/VerifiedJoseph/vigilant/commit/ce11221bf29ab170a61ced882d25ce1dc1c4c646), [`46d0b68`](https://github.com/VerifiedJoseph/vigilant/commit/46d0b68b4ecd290af6acd48bd46fb89215b137c3))

## [1.11.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.11.0) - 2026-09-15

- Reworked check interval handling ([#623](https://github.com/VerifiedJoseph/vigilant/pull/623), [`8c0d5d2`](https://github.com/VerifiedJoseph/vigilant/commit/8c0d5d2dcfebbb9ab40a594d3226613c9d2dfbc8))
- Added mbstring to required php extensions ([`6ecac9d`](https://github.com/VerifiedJoseph/vigilant/commit/6ecac9d7d4da54f63ffad05a8aa2f85767e8dbe5), [`771d10b`](https://github.com/VerifiedJoseph/vigilant/commit/771d10b703d04eef9aba2a81638c06de17b2a9cf))
- Reduced time between php script runs in docker image ([#624](https://github.com/VerifiedJoseph/vigilant/pull/624), [`a4fc9ff`](https://github.com/VerifiedJoseph/vigilant/commit/a4fc9ff54812391adb6a46bc9a022ed2632fb332))
- Dockerfile: Added tini ([#629](https://github.com/VerifiedJoseph/vigilant/pull/629), [`b60634d`](https://github.com/VerifiedJoseph/vigilant/commit/b60634dbcb43012b674ed9b45dd6ae572c5b7d5f))
- Dockerfile: Updated composer from 2.10.1 to 2.10.3 ([#621](https://github.com/VerifiedJoseph/vigilant/pull/621), [`48f346a`](https://github.com/VerifiedJoseph/vigilant/commit/48f346a9634192aeea25ece8094c08dd2ae239a2))

## [1.10.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.10.0) - 2026-08-03

- Added fallback message truncation ([#601](https://github.com/VerifiedJoseph/vigilant/pull/601), [`89e9b0a`](https://github.com/VerifiedJoseph/vigilant/commit/89e9b0aa21397a51a90202dca0f14233c9b217b1))
- Fixed undefined array key warning in `Feed\Validate` ([#600](https://github.com/VerifiedJoseph/vigilant/pull/600), [`c55dae4`](https://github.com/VerifiedJoseph/vigilant/commit/c55dae4ead5250be6bb76fa157184b03569c8965))

## [1.9.2](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.9.2) - 2026-08-01

- Updated php-feed-io/feed-io from 6.3.1 to 6.4.1 ([#592](https://github.com/VerifiedJoseph/vigilant/pull/592), [`65fa729`](https://github.com/VerifiedJoseph/vigilant/commit/65fa7291669f6442f2c738f28aa43ee33b1de665))
- Updated guzzlehttp/guzzle from 7.12.3 to 7.15.1 ([#586](https://github.com/VerifiedJoseph/vigilant/pull/586), [`d32fb20`](https://github.com/VerifiedJoseph/vigilant/commit/d32fb20f31306c3d694027679b2e862bd243b738))
- Updated verifiedjoseph/gotify-api-php from 1.11.0 to 1.11.1 ([#595](https://github.com/VerifiedJoseph/vigilant/pull/595), [`43ca024`](https://github.com/VerifiedJoseph/vigilant/commit/43ca024d82b2b3d3fc46f3024b36ddbf37e3f8c2))
- Updated verifiedjoseph/ntfy-php-library from 4.8.0 to 4.8.1 ([#594](https://github.com/VerifiedJoseph/vigilant/pull/594), [`f6b56bf`](https://github.com/VerifiedJoseph/vigilant/commit/f6b56bff01d9cbd8f9b20b4a1755fc0811009203))

## [1.9.1](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.9.1) - 2026-07-01

- Updated symfony/yaml from 7.4.1 to 7.4.12 ([#571](https://github.com/VerifiedJoseph/vigilant/pull/571), [`c8876b0`](https://github.com/VerifiedJoseph/vigilant/commit/c8876b0d4dfd283e57d1043eafc60137517857ae))
- Updated guzzlehttp/guzzle from 7.10.0 to 7.12.3 ([`20b7ede`](https://github.com/VerifiedJoseph/vigilant/commit/20b7edec6146e3fe57c88340aba6b3f5a523fd02), [`61518ff`](https://github.com/VerifiedJoseph/vigilant/commit/61518ff74f467bf73d6167b8e0cb7306b3ed348b))
- Dockerfile: Updated alpine from 3.23.3 to 3.24.1 ([`86ba7b8`](https://github.com/VerifiedJoseph/vigilant/commit/86ba7b8aabdf18472fa07757b3d0e2efe175e9c1), [`2b2df9c`](https://github.com/VerifiedJoseph/vigilant/commit/2b2df9c3dc4f86ab508a9e33797f82fb19cce532))
- Dockerfile: Updated composer from 2.9.5 to 2.10.1 ([`892d4ed`](https://github.com/VerifiedJoseph/vigilant/commit/892d4eda6fb9de1fb8f439c6b186ff603d6f64eb), [`d32b0cd`](https://github.com/VerifiedJoseph/vigilant/commit/d32b0cd7626b35568f0b86bb31d062400a333912))

## [1.9.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.9.0) - 2026-05-07

- Reworked adding items to cache ([#552](https://github.com/VerifiedJoseph/vigilant/pull/552), [`33f234a`](https://github.com/VerifiedJoseph/vigilant/commit/33f234ab90e6ab80cb5e57e6232e37b21143b627))

## [1.8.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.8.0) - 2026-05-06

- Reworked caching to prevent duplicate notifications ([#548](https://github.com/VerifiedJoseph/vigilant/pull/548), [`c282e2f`](https://github.com/VerifiedJoseph/vigilant/commit/c282e2f55fded42248925660193b84585fad2c8d))
- Updated php-feed-io/feed-io from 6.2.0 to 6.3.1 ([#550](https://github.com/VerifiedJoseph/vigilant/pull/550), [`d5056aa`](https://github.com/VerifiedJoseph/vigilant/commit/d5056aac79fb5532522eaf503a7163c7e004d50a))
- Updated verifiedjoseph/ntfy-php-library from 4.7.2 to 4.8.0 ([#540](https://github.com/VerifiedJoseph/vigilant/pull/540), [`dd4bb87`](https://github.com/VerifiedJoseph/vigilant/commit/dd4bb870345ed244d9290c6858de7c98b6ec7c19))

## [1.7.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.7.0) - 2026-03-23

- Added support for custom user agent strings ([#514](https://github.com/VerifiedJoseph/vigilant/pull/514), [`16b4a3f`](https://github.com/VerifiedJoseph/vigilant/commit/16b4a3f41ef0b55bd53b25df4673f0dae029b443))
- Added support for overriding notification titles ([#513](https://github.com/VerifiedJoseph/vigilant/pull/513), [`2c349aa`](https://github.com/VerifiedJoseph/vigilant/commit/2c349aa8ff68430cb07abc86106c27526fb18d12))
- Added support for per-feed Ntfy server URLs ([#509](https://github.com/VerifiedJoseph/vigilant/pull/509), [`271f587`](https://github.com/VerifiedJoseph/vigilant/commit/271f587219a43fb609379c49339776920c3fc602))
- Added support for per-feed Gotify server URLs ([#508](https://github.com/VerifiedJoseph/vigilant/pull/508), [`cf17c6a`](https://github.com/VerifiedJoseph/vigilant/commit/cf17c6a4ef459d0928f4a41a9e0a3a555e37033a))
- Changed the default user agent string to `Vigilant/VERSION (https://github.com/VerifiedJoseph/vigilant)`
- Updated verifiedjoseph/gotify-api-php from 1.10.2 to 1.11.0 ([#495](https://github.com/VerifiedJoseph/vigilant/pull/495), [`946579f`](https://github.com/VerifiedJoseph/vigilant/commit/946579fe2efee23c9e60a1cb1314bd5d79440d27))
- Dockerfile: Updated alpine from 3.23.2 to 3.23.3 ([#499](https://github.com/VerifiedJoseph/vigilant/pull/499), [`25c2862`](https://github.com/VerifiedJoseph/vigilant/commit/25c286250f04e8a42ecfecf794f6939e6b5ff6c2))

All changes: [v1.6.3...v1.7.0](https://github.com/VerifiedJoseph/vigilant/compare/v1.6.3...v1.7.0)

## [1.6.3](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.6.3) - 2026-01-02

- Dockerfile: Fixed php symlink. ([#484](https://github.com/VerifiedJoseph/vigilant/pull/484), [`5541953`](https://github.com/VerifiedJoseph/vigilant/commit/55419534e161c76cffdea4433fb5d06be37b9583))

All changes: [v1.6.2...v1.6.3](https://github.com/VerifiedJoseph/vigilant/compare/v1.6.2...v1.6.3)

## [1.6.2](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.6.2) - 2026-01-01

- Updated php from 8.2 to 8.3 ([#481](https://github.com/VerifiedJoseph/vigilant/pull/481), [`110d4df`](https://github.com/VerifiedJoseph/vigilant/commit/110d4dfbe899fb80f33c956eb342479c9d617d53))
- Updated user agent string ([#477](https://github.com/VerifiedJoseph/vigilant/pull/477), [`f108628`](https://github.com/VerifiedJoseph/vigilant/commit/f10862852d75800df485152fd2daf61aeff82140))
- Updated php-feed-io/feed-io from 6.1.2 to 6.2.0 ([#464](https://github.com/VerifiedJoseph/vigilant/pull/464), [`a3cb8bb`](https://github.com/VerifiedJoseph/vigilant/commit/a3cb8bb02e124c5a49fede6d01bd23932881cfb2))
- Dockerfile: Updated composer from 2.8 to 2.9 ([#466](https://github.com/VerifiedJoseph/vigilant/pull/466), [`bb72b9f`](https://github.com/VerifiedJoseph/vigilant/commit/bb72b9fe7fc8b457d573f1088d74ba6ec7eef72a))
- Dockerfile: Updated alpine from 3.22.2 to 3.23.2 ([#476](https://github.com/VerifiedJoseph/vigilant/pull/476), [`6049a2f`](https://github.com/VerifiedJoseph/vigilant/commit/6049a2fce94e3d80d9161436171b79d89aa62f92))

All changes: [v1.6.1...v1.6.2](https://github.com/VerifiedJoseph/vigilant/compare/v1.6.1...v1.6.2)

## [1.6.1](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.6.1) - 2025-11-03

- Updated php-feed-io/feed-io from 6.1.1 to 6.1.2 ([#442](https://github.com/VerifiedJoseph/vigilant/pull/442), [`f136788`](https://github.com/VerifiedJoseph/vigilant/commit/f136788c022fae184d4ebacb33e6c2ba2b69f07b))
- Updated symfony/yaml from 7.3.3 to 7.3.5 ([#449](https://github.com/VerifiedJoseph/vigilant/pull/449), [`7763c50`](https://github.com/VerifiedJoseph/vigilant/commit/7763c50e6a18cca31582179983796f99e430ab25))
- Dockerfile: Updated alpine from 3.22.1 to 3.22.2 ([#453](https://github.com/VerifiedJoseph/vigilant/pull/453), [`45d850a`](https://github.com/VerifiedJoseph/vigilant/commit/45d850a9cfc595c5dd7d01d7352d7f8a6e24628b))

All changes: [v1.6.0...v1.6.1](https://github.com/VerifiedJoseph/vigilant/compare/v1.6.0...v1.6.1)

## [1.6.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.6.0) - 2025-09-03

- Replaced unmaintained dependency [alexdebril/feed-io](https://github.com/alexdebril/feed-io) with [php-feed-io/feed-io](https://github.com/php-feed-io/feed-io). ([#436](https://github.com/VerifiedJoseph/vigilant/pull/436), [`1af6f07`](https://github.com/VerifiedJoseph/vigilant/commit/1af6f07805dc7d3407b7892990614fe625cb82c8))
- Updated symfony/yaml from 7.3.2 to 7.3.3 ([#425](https://github.com/VerifiedJoseph/vigilant/pull/425), [`6666d07`](https://github.com/VerifiedJoseph/vigilant/commit/6666d07e7dcd554f386acd536b5d7bdc17eb06e6))
- Updated guzzlehttp/guzzle from 7.9.3 to 7.10.0 ([#428](https://github.com/VerifiedJoseph/vigilant/pull/428), [`3222280`](https://github.com/VerifiedJoseph/vigilant/commit/322228058a8351c98506ef181ee498263592bd6c))
- Updated verifiedjoseph/ntfy-php-library from 4.7.1 to 4.7.2 ([#426](https://github.com/VerifiedJoseph/vigilant/pull/426), [`885b6ac`](https://github.com/VerifiedJoseph/vigilant/commit/885b6acd3a89b3169336a6c78521c53fd1dac0c8))
- Updated verifiedjoseph/gotify-api-php from 1.10.1 to 1.10.2 ([#435](https://github.com/VerifiedJoseph/vigilant/pull/435), [`ee5e2da`](https://github.com/VerifiedJoseph/vigilant/commit/ee5e2da1232228ba9c760e5fed23854f8cc3a0fa))

All changes: [v1.5.4...v1.6.0](https://github.com/VerifiedJoseph/vigilant/compare/v1.5.4...v1.6.0)

## [1.5.4](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.5.4) - 2025-08-01

- Updated symfony/yaml from 7.3.1 to 7.3.2 ([#418](https://github.com/VerifiedJoseph/vigilant/pull/418), [`6ed1283`](https://github.com/VerifiedJoseph/vigilant/commit/6ed12834c044cd795bea65594cf96ee7a4e4e460))
- Dockerfile: Updated alpine from 3.22.0 to 3.22.1 ([#423](https://github.com/VerifiedJoseph/vigilant/pull/423), [`2cea1e0`](https://github.com/VerifiedJoseph/vigilant/commit/2cea1e0477039f5e697063673b8dc6ca58e04f04))
- Dockerfile: Create cache folder and remove redundant docker folder ([#415](https://github.com/VerifiedJoseph/vigilant/pull/415), [`0181106`](https://github.com/VerifiedJoseph/vigilant/commit/01811061bbae0df24368ef648521b8e3c86a6d7b))

All changes: [v1.5.3...v1.5.4](https://github.com/VerifiedJoseph/vigilant/compare/v1.5.3...v1.5.4)

## [1.5.3](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.5.3) - 2025-07-02

- Updated symfony/yaml from 7.3.0 to 7.3.1 ([#411](https://github.com/VerifiedJoseph/vigilant/pull/411), [`8e95083`](https://github.com/VerifiedJoseph/vigilant/commit/8e950831560cdf2b8747d7f8c29450b937eff95f))

All changes: [v1.5.2...v1.5.3](https://github.com/VerifiedJoseph/vigilant/compare/v1.5.2...v1.5.3)

## [1.5.2](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.5.2) - 2025-06-10

- Fixed fatal error when processing some atom feeds. Commit by [@PhilRW](https://github.com/PhilRW) ([#404](https://github.com/VerifiedJoseph/vigilant/pull/404), [`d0354d7`](https://github.com/VerifiedJoseph/vigilant/commit/d0354d7eccabd33641f26cf19391f4f1c0e84c0b))
- Updated symfony/yaml from 7.2.5 to 7.3.0 ([#399](https://github.com/VerifiedJoseph/vigilant/pull/399), [`7672441`](https://github.com/VerifiedJoseph/vigilant/commit/7672441e1a13aa390f7d16cba4bacc8306d410e8))
- Dockerfile: Updated alpine from 3.21.3 to 3.22.0 ([#402](https://github.com/VerifiedJoseph/vigilant/pull/402), [`119262f`](https://github.com/VerifiedJoseph/vigilant/commit/119262ff66bbd9c92c344bc800f0d77b7aac9c38))

All changes: [v1.5.1...v1.5.2](https://github.com/VerifiedJoseph/vigilant/compare/v1.5.1...v1.5.2)

## [1.5.1](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.5.1) - 2025-04-01

- Updated symfony/yaml from 7.2.3 to 7.2.5 ([#378](https://github.com/VerifiedJoseph/vigilant/pull/378), [`4f730b1`](https://github.com/VerifiedJoseph/vigilant/commit/4f730b127db5eadaf2c1439d47139159423f7330))
- Updated guzzlehttp/guzzle from 7.9.2 to 7.9.3 ([#377](https://github.com/VerifiedJoseph/vigilant/pull/377), [`c192bb6`](https://github.com/VerifiedJoseph/vigilant/commit/c192bb6b427cd74523e5c21e9aed45374c16a727))
- Updated verifiedjoseph/gotify-api-php from 1.10.0 to 1.10.1 ([#384](https://github.com/VerifiedJoseph/vigilant/pull/384), [`b636c22`](https://github.com/VerifiedJoseph/vigilant/commit/b636c22733c89342c062b640f84644e79f694c05))
- Updated verifiedjoseph/ntfy-php-library from 4.7.0 to 4.7.1 ([#382](https://github.com/VerifiedJoseph/vigilant/pull/382), [`10df00e`](https://github.com/VerifiedJoseph/vigilant/commit/10df00ecee0d8b82675250e1986cddf336493e60))
- Dockerfile: Updated alpine from 3.21.2 to 3.21.3 ([#368](https://github.com/VerifiedJoseph/vigilant/pull/368), [`2a08d2a`](https://github.com/VerifiedJoseph/vigilant/commit/2a08d2a1fdf4aa87c413c4354ac8efdd9485e9f1))

All changes: [v1.5.0...v1.5.1](https://github.com/VerifiedJoseph/vigilant/compare/v1.5.0...v1.5.1)

## [1.5.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.5.0) - 2025-02-03

- Added option for truncating notification text ([#339](https://github.com/VerifiedJoseph/vigilant/pull/339), [`4edde55`](https://github.com/VerifiedJoseph/vigilant/commit/4edde55230cb380583ea1fb2dc1581e5c5d6dc1e))
- Refactored cache class ([#337](https://github.com/VerifiedJoseph/vigilant/pull/337), [`feffc99`](https://github.com/VerifiedJoseph/vigilant/commit/feffc99717b365e338df79bbbcb41dbe96cbcb56))
- Updated symfony/yaml from 7.2.0 to 7.2.3 ([#344](https://github.com/VerifiedJoseph/vigilant/pull/344), [`f4c1fd7`](https://github.com/VerifiedJoseph/vigilant/commit/f4c1fd7a4ab6a376c7a19754581b52cc15b9db78))
- Dockerfile: Bump alpine from 3.21.0 to 3.21.2 ([#341](https://github.com/VerifiedJoseph/vigilant/pull/341), [`6ac2356`](https://github.com/VerifiedJoseph/vigilant/commit/6ac235678f3a13c8028b4e01a00a037befe4ac2d))
- Dockerfile: Bump composer from 2.8.4 to 2.8.5 ([#342](https://github.com/VerifiedJoseph/vigilant/pull/42), [`3da7b28`](https://github.com/VerifiedJoseph/vigilant/commit/3da7b28da2f6c2f5b7cf85ca60e640d0b1c32544))

All changes: [v1.4.7...v1.5.0](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.7...v1.5.0)

## [1.4.7](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.7) - 2024-12-30

- Updated verifiedjoseph/ntfy-php-library from 4.6.2 to 4.7.0 ([#325](https://github.com/VerifiedJoseph/vigilant/pull/325), [`768e186`](https://github.com/VerifiedJoseph/vigilant/commit/768e18662a08c20e38be7dc7b289755d8b40bb09))
- Updated verifiedjoseph/gotify-api-php from 1.9.0 to 1.10.0 ([#326](https://github.com/VerifiedJoseph/vigilant/pull/326), [`76ea314`](https://github.com/VerifiedJoseph/vigilant/commit/76ea314773480c3e19c6735ff1a5592b2e831d2d))
- Dockerfile: Updated alpine from 3.20.3 to 3.21.0 ([#323](https://github.com/VerifiedJoseph/vigilant/pull/323), [`5ba7bf6`](https://github.com/VerifiedJoseph/vigilant/commit/5ba7bf64343f68188f52f1844e96b4dcdf32ee14))
- Dockerfile: Updated composer from 2.8.3 to 2.8.4 ([#320](https://github.com/VerifiedJoseph/vigilant/pull/320), [`d7ec60a`](https://github.com/VerifiedJoseph/vigilant/commit/d7ec60ae56dc0e5235506621377148621f67cca6))

All changes: [v1.4.6...v1.4.7](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.6...v1.4.7)

## [1.4.6](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.6) - 2024-12-02

- Updated user agent string ([#315](https://github.com/VerifiedJoseph/vigilant/pull/315), [`d9ad5bd`](https://github.com/VerifiedJoseph/vigilant/commit/d9ad5bd2bd2e447cfa805545d42dc67980a11328))
- Updated symfony/yaml from 7.1.6 to 7.2.0 ([#314](https://github.com/VerifiedJoseph/vigilant/pull/314), [`07b9a26`](https://github.com/VerifiedJoseph/vigilant/commit/07b9a26f053afdac2babf06b6dcd82821b27902a))
- Dockerfile: Updated composer from 2.8.2 to 2.8.3 ([#304](https://github.com/VerifiedJoseph/vigilant/pull/304), [`399a392`](https://github.com/VerifiedJoseph/vigilant/commit/399a3924f3c9e6b6f6d96dedad03d0bd4944f006))

All changes: [v1.4.5...v1.4.6](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.5...v1.4.6)

## [1.4.5](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.5) - 2024-11-01

- Updated symfony/yaml from 7.1.5 to 7.1.6 ([#290](https://github.com/VerifiedJoseph/vigilant/pull/290), [`6317445`](https://github.com/VerifiedJoseph/vigilant/commit/63174453ec6b818a9ddf56908c1528c815c8018c))
- Dockerfile: Updated composer from 2.7.9 to 2.8.1 ([#280](https://github.com/VerifiedJoseph/vigilant/pull/280), [`8bdaad2`](https://github.com/VerifiedJoseph/vigilant/commit/8bdaad2caad61ee1ad0b694f0b0a79bbf4bf0f87))
- Dockerfile: Updated composer from 2.8.1 to 2.8.2 ([#296](https://github.com/VerifiedJoseph/vigilant/pull/296), [`1834211`](https://github.com/VerifiedJoseph/vigilant/commit/183421184cdadc1c4c16c8f7bbbed84639ce03bf))

All changes: [v1.4.4...v1.4.5](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.4...v1.4.5)

## [1.4.4](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.4) - 2024-10-01

- Updated symfony/yaml from 7.1.4 to 7.1.5 ([#271](https://github.com/VerifiedJoseph/vigilant/pull/271), [`4f51691`](https://github.com/VerifiedJoseph/vigilant/commit/4f516912188ace9a399a2a4b9cacb3753a8e5e77))
- Dockerfile: Updated alpine from 3.20.2 to 3.20.3 ([#272](https://github.com/VerifiedJoseph/vigilant/pull/272), [`58c266e`](https://github.com/VerifiedJoseph/vigilant/commit/58c266e0dcf366c02b2d5cf910d41ad0141d60da))
- Dockerfile: Updated composer from 2.7.8 to 2.7.9 ([#273](https://github.com/VerifiedJoseph/vigilant/pull/273), [`0c9b976`](https://github.com/VerifiedJoseph/vigilant/commit/0c9b976d82f51a4832ab0362c47e97fa88d62cdf))

All changes: [v1.4.3...v1.4.4](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.3...v1.4.4)

## [1.4.3](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.3) - 2024-09-01

- Updated symfony/yaml from 7.1.1 to 7.1.4 ([#259](https://github.com/VerifiedJoseph/vigilant/pull/259), [`15a806b`](https://github.com/VerifiedJoseph/vigilant/commit/15a806bfea6e875f881221c4f9e080c677f33914))
- Dockerfile: Updated composer from 2.7.7 to 2.7.8 ([#257](https://github.com/VerifiedJoseph/vigilant/pull/257), [`d9f0196`](https://github.com/VerifiedJoseph/vigilant/commit/d9f019670d10b8d6e69704bef6381b5c301747b3))

All changes: [v1.4.2...v1.4.3](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.2...v1.4.3)

## [1.4.2](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.2) - 2024-08-01

- Updated guzzlehttp/guzzle from 7.9.1 to 7.9.2 ([#245](https://github.com/VerifiedJoseph/vigilant/pull/245), [`91d531e`](https://github.com/VerifiedJoseph/vigilant/commit/91d531e68882e7875f9540fdd376d366635bacd8))
- Updated verifiedjoseph/ntfy-php-library from 4.6.1 to 4.6.2 ([#252](https://github.com/VerifiedJoseph/vigilant/pull/252), [`224f341`](https://github.com/VerifiedJoseph/vigilant/commit/224f341c59e8cd98aea23b11f7736a4a800df39f))
- Updated verifiedjoseph/gotify-api-php from 1.8.4 to 1.9.0 ([#251](https://github.com/VerifiedJoseph/vigilant/pull/251), [`2ceb62f`](https://github.com/VerifiedJoseph/vigilant/commit/2ceb62f5d1b2263d3a0febd77d5d73d9d9474dc7))

All changes: [v1.4.1...v1.4.2](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.1...v1.4.2)

## [1.4.1](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.1) - 2024-07-23

- Updated guzzlehttp/guzzle from 7.9.0 to 7.9.1 ([#237](https://github.com/VerifiedJoseph/vigilant/pull/237), [`3a0ce77`](https://github.com/VerifiedJoseph/vigilant/commit/3a0ce77ee0440dac46a34e18a01add71cdbac642))
- Updated verifiedjoseph/ntfy-php-library from 4.6.0 to 4.6.1 ([#236](https://github.com/VerifiedJoseph/vigilant/pull/236), [`3215c6f`](https://github.com/VerifiedJoseph/vigilant/commit/3215c6f81be2cf02df7e5f2e01615797c01b1614))
- Updated verifiedjoseph/gotify-api-php from 1.8.3 to 1.8.4 ([#235](https://github.com/VerifiedJoseph/vigilant/pull/235), [`e01501d`](https://github.com/VerifiedJoseph/vigilant/commit/e01501da97b8c0cedab59e760cf7a9ec69a3f8af))
- Dockerfile: Updated alpine from 3.20.1 to 3.20.2 ([#238](https://github.com/VerifiedJoseph/vigilant/pull/238), [`59201ad`](https://github.com/VerifiedJoseph/vigilant/commit/59201ad3c02fa8554c1b09d2333a1ebbc40a1dad))

All changes: [v1.4.0...v1.4.1](https://github.com/VerifiedJoseph/vigilant/compare/v1.4.0...v1.4.1)

## [1.4.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.4.0) - 2024-07-21

- Added active hours. ([#220](https://github.com/VerifiedJoseph/vigilant/pull/220), [`57b76d4`](https://github.com/VerifiedJoseph/vigilant/commit/57b76d4bdc7eff11a7236d579a33f0facb712e33))
- Dropped support for php 8.1 ([#230](https://github.com/VerifiedJoseph/vigilant/pull/230), [`8cb208b`](https://github.com/VerifiedJoseph/vigilant/commit/8cb208bc6a139685b71c1c72b2fc3f2fbb0fe55c))
- Updated symfony/yaml from 6.4.8 to 7.1.1 ([#222](https://github.com/VerifiedJoseph/vigilant/pull/222), [`c038e1e`](https://github.com/VerifiedJoseph/vigilant/commit/c038e1e82e557943884439ea5e51d06946197661))
- Updated guzzlehttp/guzzle from 7.8.1 to 7.9.0 ([#223](https://github.com/VerifiedJoseph/vigilant/pull/223), [`25cc8ea`](https://github.com/VerifiedJoseph/vigilant/commit/25cc8ea9ed53f07b860b03d68a16a9a9abdc0f49))
- Updated verifiedjoseph/ntfy-php-library from 4.5.2 to 4.6.0 ([#226](https://github.com/VerifiedJoseph/vigilant/pull/226), [`e88b1f3`](https://github.com/VerifiedJoseph/vigilant/commit/e88b1f333387037cc0c945861bd3d5369ab25bc5))
- Updated verifiedjoseph/gotify-api-php from 1.8.2 to 1.8.3 ([#227](https://github.com/VerifiedJoseph/vigilant/pull/227), [`a53bf80`](https://github.com/VerifiedJoseph/vigilant/commit/a53bf80c3fa413a5d60585baedeb81833eed69ea))

All changes: [v1.3.0...v1.4.0](https://github.com/VerifiedJoseph/vigilant/compare/v1.3.0...v1.4.0)

## [1.3.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.3.0) - 2024-07-02

- Added feeds file option for notification title prefixes. ([#193](https://github.com/VerifiedJoseph/vigilant/pull/193), [`df3690b`](https://github.com/VerifiedJoseph/vigilant/commit/df3690b0caa8d1516cdcf0c911849ddcf1849e20))
- Added cache format versioning. ([#194](https://github.com/VerifiedJoseph/vigilant/pull/194), [`72034d0`](https://github.com/VerifiedJoseph/vigilant/commit/72034d052d25a191313ff4ed9e8122567b933d69))
- Updated Firefox version in user agent string from 123 to 127. ([#216](https://github.com/VerifiedJoseph/vigilant/pull/216), [`f2849d3`](https://github.com/VerifiedJoseph/vigilant/commit/f2849d3b40feb3e8f6a4608d0c05ff8a96e6b9dc))
- Docker: Replaced php daemon script with bash script. ([#185](https://github.com/VerifiedJoseph/vigilant/pull/185), [`577c350`](https://github.com/VerifiedJoseph/vigilant/commit/577c350eb98ecb5510e558825dbc2b8137a420f6))
- Updated verifiedjoseph/gotify-api-php from 1.8.1 to 1.8.2 ([#206](https://github.com/VerifiedJoseph/vigilant/pull/206), [`aae4acd`](https://github.com/VerifiedJoseph/vigilant/commit/aae4acd962cc0ab7e193d6aa0a68bcfdb053d027))
- Updated symfony/yaml from 6.4.7 to 6.4.8 ([#204](https://github.com/VerifiedJoseph/vigilant/pull/204), [`9714b36`](https://github.com/VerifiedJoseph/vigilant/commit/9714b3604096df69b508e76da5d9945db3edbc7e))
- Dockerfile: Updated composer from 2.7.4 to 2.7.6 ([#186](https://github.com/VerifiedJoseph/vigilant/pull/186), [`eaff081`](https://github.com/VerifiedJoseph/vigilant/commit/eaff081adedffa9931741feae7f5a10b40cbc7f2))
- Dockerfile: Updated composer from 2.7.6 to 2.7.7 ([#208](https://github.com/VerifiedJoseph/vigilant/pull/208), [`1be7493`](https://github.com/VerifiedJoseph/vigilant/commit/1be749315cbd6633494ea5db03a1a691e64dfec2))
- Dockerfile: Updated alpine from 3.19.1 to 3.20.0 ([#202](https://github.com/VerifiedJoseph/vigilant/pull/202), [`3a8f64f`](https://github.com/VerifiedJoseph/vigilant/commit/3a8f64f69ce6506c10666c4cba162d3ac807f343))
- Dockerfile: Updated alpine from 3.20.0 to 3.20.1 ([#207](https://github.com/VerifiedJoseph/vigilant/pull/207), [`97c7763`](https://github.com/VerifiedJoseph/vigilant/commit/97c77637b3a08afee6889cb6246e67c5f1b73144))

All changes: [v1.2.0...v1.3.0](https://github.com/VerifiedJoseph/vigilant/compare/v1.2.0...v1.3.0)

## [1.2.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.2.0) - 2024-04-29

- Fixed fatal error when calling Config class method `getNtfyAuthMethod()`. ([#183](https://github.com/VerifiedJoseph/vigilant/pull/183), [`3a2db0a`](https://github.com/VerifiedJoseph/vigilant/commit/3a2db0afb1d32e0d8079b181a4f758d32b52d963))
- Added environment variable `VIGILANT_VERBOSE` to control logging. ([#173](https://github.com/VerifiedJoseph/vigilant/pull/173), [`e3de7ff`](https://github.com/VerifiedJoseph/vigilant/commit/e3de7ff61503b6fd3f770c985b9642299b58e733))
- Added Logger class. ([#172](https://github.com/VerifiedJoseph/vigilant/pull/172), [`b696629`](https://github.com/VerifiedJoseph/vigilant/commit/b696629bc82d791c55813367621a88436a2d99e8))
- Dockerfile: Updated composer from 2.7.2 to 2.7.4 ([#182](https://github.com/VerifiedJoseph/vigilant/pull/182), [`1432124`](https://github.com/VerifiedJoseph/vigilant/commit/14321247797e584ae56633f3b36cebb7e8c85421))
- Composer: Updated symfony/yaml from 6.4.3 to 6.4.7 ([#175](https://github.com/VerifiedJoseph/vigilant/pull/175), [`e4b874e`](https://github.com/VerifiedJoseph/vigilant/commit/e4b874e1a383ccb4347964b04074450cd74aebb2))

All changes: [v1.1.0...v1.2.0](https://github.com/VerifiedJoseph/vigilant/compare/v1.1.0...v1.2.0)

## [1.1.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.1.0) - 2024-04-19

- Re-implemented docker. ([#154](https://github.com/VerifiedJoseph/vigilant/pull/154), [`9b6b8d3`](https://github.com/VerifiedJoseph/vigilant/commit/9b6b8d3660053de8277ab3bf2c74815460e066af))
- Added Gotify priority environment variable. ([#159](https://github.com/VerifiedJoseph/vigilant/pull/159), [`4f86a67`](https://github.com/VerifiedJoseph/vigilant/commit/4f86a676f209e1b9e76af6f2c150d09f3290f33e))
- Added Ntfy priority environment variable. ([#158](https://github.com/VerifiedJoseph/vigilant/pull/158), [`a6900fe`](https://github.com/VerifiedJoseph/vigilant/commit/a6900fed4eef12346338407fa61997687fd5a581))
- Added timezone environment variable. ([#155](https://github.com/VerifiedJoseph/vigilant/pull/155), [`708d8fb`](https://github.com/VerifiedJoseph/vigilant/commit/708d8fb640d14717739a5bc2a409680e50351324))
- Removed undocumented `QUIET` environment variable. ([#138](https://github.com/VerifiedJoseph/vigilant/pull/138), [`9f6d84e`](https://github.com/VerifiedJoseph/vigilant/commit/9f6d84eb4d52b53eb9aff3bbeff1d5934cf60385))

All changes: [v1.0.1...v1.1.0](https://github.com/VerifiedJoseph/vigilant/compare/v1.0.1...v1.1.0)

## [1.0.1](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.0.1) - 2024-03-25

- Updated dependency `verifiedjoseph/ntfy-php-library` from 4.5.1 to 4.5.2 ([#119](https://github.com/VerifiedJoseph/vigilant/pull/119), [`aec7a3f`](https://github.com/VerifiedJoseph/vigilant/commit/aec7a3fa906996ff99fcfa9318fd6ae0f842c94d))

All changes: [v1.0.0...v1.0.1](https://github.com/VerifiedJoseph/vigilant/compare/v1.0.0...v1.0.1)

## [1.0.0](https://github.com/VerifiedJoseph/vigilant/releases/tag/v1.0.0) - 2024-03-05

Initial release
