# Pantheon Content Publisher for Drupal

The Pantheon Content Publisher module allows you to integrate content created in Google Docs to your Drupal website.

Refer the [documentation](https://pcc.pantheon.io/pantheon-content-publisher-for-drupal) for more information about installation and configuration of module.
## Requirements

-  A Google Workspace Account
-  Drupal 10+ site with PHP 8.2+ (tested through PHP 8.5)
-  For sites hosted on Pantheon, enable [Pantheon Search](https://docs.pantheon.io/solr) and configure the search version in your `pantheon.yml`. Follow the instructions [here](https://docs.pantheon.io/guides/solr-drupal/solr-drupal#enable-at-the-site-level)

## Installation

To install this module via Composer, run the following command
```
composer require drupal/pantheon_content_publisher:"^1.0"

```
The module requires a backend Search API plugin. For sites hosted on Pantheon, it is recommended to use the Search API Pantheon module.

To install Search API Pantheon Module, run the following command
```
composer require drupal/search_api_pantheon:^8

```
After installing the Content Publisher and Search API Pantheon modules locally with Composer, push the `composer.json` and `composer.lock` files to your Pantheon environment.


## Feedback and Collaboration

Bug reports and feature requests should be posted in the Github repository. For code changes, please submit pull requests against the GitHub repository rather than posting pull requests or patches to drupal.org.

### drupal.org mirror

Every branch pushed to GitHub is mirrored to drupal.org by the "Mirror code on D.org" workflow (`.github/workflows/mirror.yml`). It only pushes and never deletes, so a feature branch deleted on GitHub (for example after a merge) stays on drupal.org. Prune those leftovers with [prune-dorg-branches.sh](https://github.com/pantheon-systems/scratchpad/blob/main/pwtyler/site-5788-dorg-mirror-cleanup/prune-dorg-branches.sh): run `prune-dorg-branches.sh pantheon-content-publisher-drupal pantheon_content_publisher` for a dry-run list. Deleting requires drupal.org maintainer access.

If a push is rejected as non-fast-forward, the drupal.org branch has diverged from GitHub (for example after a force push). The mirror will keep failing for that branch until a drupal.org maintainer deletes or resets it.

## Documentation

Documentation is available at [pcc.pantheon.io/pantheon-content-publisher-for-drupal](https://pcc.pantheon.io/pantheon-content-publisher-for-drupal)

