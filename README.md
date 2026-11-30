# Meros Portal

Customer portals for Meros-Powered themes.

## Testing before a pull request or release

From a consuming theme with the package installed, run:

```sh
wp meros:test settings --all --provider=meros_portal
```

This checks package setting registration in isolated WordPress and requires a
dedicated test database. Portal currently has no package-specific regression
suite; add focused `tests/Unit` and `tests/Integration` coverage when introducing
behavior rather than treating registration checks as full portal validation.
See the [testing workflow](https://github.com/mirror-and-mountain/meros-docs/blob/main/framework/testing/README.md)
for setup and CI/release gates.
