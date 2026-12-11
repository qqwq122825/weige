# 韩国咨询落地页 / weige

PHP + 原生 JavaScript + SQLite，单表单，中文线索管理后台。

## 运行
PHP 8.1+，pdo_sqlite、openssl、mbstring。站点根目录必须指向 `public/`，不可公开项目根目录。

本地：`APP_ENV=local php -S 127.0.0.1:18761 -t public`

生产：将 `config/local.example.php` 复制为 `config/local.php`。设置 PHP-FPM 用户可写私有 `var/` 目录。程序自动建表，无需 MySQL。首次管理员凭据在私有 `var/bootstrap-admin.json`，不要提交 Git。

## 数据保护
`var/app.sqlite`、`var/key`、会话、日志、初始密码与 `config/local.php` 不进 Git。升级仅更新代码，不能覆盖或清空运行数据。数据库与密钥需一起安全备份。每天通过计划任务执行 `php bin/maintain.php`。

生产地域默认仅韩国，国家信息只信任来自官方 Cloudflare 网段的请求头。需要 Cloudflare IP Geolocation、HTTPS、真实运营主体与隐私邮箱；未完成发布前不接收正式咨询。后台与管理员预览不按国家阻断。

## 检查
`python3 tests/smoke.py`

仅使用两张非露骨参考图片；运营者仍须确认素材授权及适用隐私、广告要求。没有第三方表单追踪或审核规避机制。未经大流量压测。
