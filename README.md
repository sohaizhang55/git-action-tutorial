# git-action-tutorial

GitHub Actions CI 的最小示例。每次 push、发 PR，或者在 Actions 页面手动触发时，都会运行 [.github/workflows/ci.yml](.github/workflows/ci.yml) 里的 3 个检查任务。它们并行执行，互不影响：

| 任务 | 做什么 |
|---|---|
| PHP 语法检查 | 对所有 `.php` 文件执行 `php -l` |
| 单元测试 | 在 PHP 8.3 和 8.4 上分别执行 `composer install` 和 `phpunit` |
| Shell 脚本检查 | 对所有 `.sh` 文件执行 `bash -n` 和 `shellcheck` |

## 本地运行同样的检查

```bash
composer install
vendor/bin/phpunit
find . -name '*.php' -not -path './vendor/*' -exec php -l {} \;
find . -name '*.sh' -not -path './vendor/*' -exec bash -n {} \;
```

## 故意让 CI 失败看看

- 在 `src/Money.php` 里删掉一个分号 → 「PHP 语法检查」失败
- 把 `tests/MoneyTest.php` 里的期望值 `'0.30000000'` 改成别的 → 「单元测试」失败
- 在 `scripts/deploy.sh` 里删掉一个 `}` → 「Shell 脚本检查」失败
