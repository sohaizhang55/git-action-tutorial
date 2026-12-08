**English** | [中文](README.zh.md)

# git-action-tutorial

A practice project for learning GitHub Actions CI/CD. It uses a very small PHP project to practise CI checks, the PR workflow, and how to use Secrets and Variables.

## Workflows

### CI: [.github/workflows/ci.yml](.github/workflows/ci.yml)

Runs on a push to `main`, when a PR is opened, or when triggered manually from the Actions page. The 3 check jobs run in parallel and do not affect each other:

| Job | What it does |
|---|---|
| `PHP 语法检查` (PHP syntax check) | Runs `php -l` on every `.php` file |
| `单元测试` (unit tests) | Runs `composer install` and `phpunit` on PHP 8.4 |
| `Shell 脚本检查` (shell script check) | Runs `bash -n` and `shellcheck` on every `.sh` file |

### Release (CD): [.github/workflows/release.yml](.github/workflows/release.yml)

Runs when a tag starting with `v` is pushed:

```bash
git tag v1.1.0
git push origin v1.1.0
```

The 3 jobs run in sequence; if one fails, the ones after it do not run:

| Job | What it does |
|---|---|
| `CI 检查` (CI checks) | Reuses all the checks from `ci.yml` directly (a `workflow_call` trigger was added to `ci.yml`) |
| `打包并发布 Release` (package and publish Release) | Runs `composer install --no-dev`, packs the files needed at runtime, such as `src/` and `vendor/`, into `app-v1.1.0.zip`, then creates a GitHub Release with this zip attached |
| `部署` (deploy) | Downloads the zip from the Release, uses [scripts/deploy.sh](scripts/deploy.sh) to deploy it to the `deploy-target/` directory on the runner (simulating a server), then runs a health check with the deployed code |

Directory layout after deployment:

```
deploy-target/
├── releases/
│   └── app-v1.1.0/            each version is extracted into its own directory
└── current -> releases/app-v1.1.0   symlink pointing to the version in use
```

The runner is destroyed when the job ends, so `deploy-target/` can only be seen in the logs. To deploy to a real server later, only the `部署` (deploy) job needs to change: run `deploy.sh` on the server over SSH.

### Secrets and Variables demo: [.github/workflows/demo-secrets.yml](.github/workflows/demo-secrets.yml)

Triggered manually from the Actions page (Run workflow). It prints the values of two variables and verifies that the secret can be read, but is masked as `***` in the logs.

Before running it, add the following under Settings → Secrets and variables → Actions:

| Type | Name |
|---|---|
| Secret | `DEMO_SECRET` |
| Variable | `DEMO_VARIABLE_1`, `DEMO_VARIABLE_2` |

## Run the same checks locally

Requires PHP 8.4 (with the bcmath extension) and Composer.

```bash
composer install
vendor/bin/phpunit
find . -name '*.php' -not -path './vendor/*' -exec php -l {} \;
find . -name '*.sh' -not -path './vendor/*' -exec bash -n {} \;
```

## Break CI on purpose to see what happens

- Delete a semicolon in `src/Money.php` → `PHP 语法检查` (PHP syntax check) fails
- Change the expected value `'0.30000000'` in `tests/MoneyTest.php` to something else → `单元测试` (unit tests) fails
- Delete a `}` in `scripts/deploy.sh` → `Shell 脚本检查` (shell script check) fails

## Study notes

- **PR workflow**: create a branch from `main` → commit and push → open a PR → merge once CI passes → delete the branch → locally run `git checkout main && git pull`
- **Secrets and Variables**: put sensitive values in Secrets, which are masked automatically in the logs; put non-sensitive config in Variables, or write it directly in the yml. `secrets.xxx` cannot be referenced directly in `if:`; put it into `env` first
- **Tags and Releases**: a tag is a Git feature that marks a specific commit; a Release is a GitHub feature built on top of a tag. Pushing a tag alone does not create a Release automatically
- **CI and CD**: CI checks the code, CD handles release and deployment; CD only runs after CI passes
- **Reusing workflows**: add `on: workflow_call` to the workflow being reused, and in the caller write `uses: ./.github/workflows/xxx.yml` in a job; then use `needs:` so later jobs wait for it to pass
