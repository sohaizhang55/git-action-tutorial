# git-action-tutorial

学习 GitHub Actions CI/CD 的练习项目。用一个很小的 PHP 项目，练习 CI 检查、PR 流程，以及 Secrets 和 Variables 的用法。

## Workflows

### CI：[.github/workflows/ci.yml](.github/workflows/ci.yml)

push 到 `main`、发 PR，或者在 Actions 页面手动触发时运行。3 个检查任务并行执行，互不影响：

| 任务 | 做什么 |
|---|---|
| PHP 语法检查 | 对所有 `.php` 文件执行 `php -l` |
| 单元测试 | 在 PHP 8.4 上执行 `composer install` 和 `phpunit` |
| Shell 脚本检查 | 对所有 `.sh` 文件执行 `bash -n` 和 `shellcheck` |

### Secrets 和 Variables 演示：[.github/workflows/demo-secrets.yml](.github/workflows/demo-secrets.yml)

在 Actions 页面手动触发（Run workflow）。打印两个 variable 的值，并验证 secret 能读取到，但在日志里会被遮成 `***`。

运行前需要在 Settings → Secrets and variables → Actions 里添加：

| 类型 | 名称 |
|---|---|
| Secret | `DEMO_SECRET` |
| Variable | `DEMO_VARIABLE_1`、`DEMO_VARIABLE_2` |

## 本地运行同样的检查

需要 PHP 8.4（带 bcmath 扩展）和 Composer。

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

## 学习笔记

- **PR 流程**：从 `main` 开分支 → 提交并推送 → 发 PR → CI 通过后合并 → 删除分支 → 本地 `git checkout main && git pull`
- **Secrets 和 Variables**：密钥放 Secrets，日志里自动遮住；不敏感的配置放 Variables，或者直接写在 yml 里。`if:` 里不能直接引用 `secrets.xxx`，要先放进 `env`
- **tag 和 Release**：tag 是 Git 的功能，用来标记某个提交；Release 是 GitHub 的功能，建立在 tag 之上。只推送 tag 不会自动生成 Release
- **CI 和 CD**：CI 负责检查代码，CD 负责发布和部署，CI 通过之后才执行 CD
