# 韩国咨询落地页 / weige

PHP + 原生 JavaScript + SQLite，单表单，中文线索管理后台。

## 运行
PHP 8.1+，pdo_sqlite、openssl、mbstring。站点根目录必须指向 `public/`，不可公开项目根目录。

本地：`APP_ENV=local php -S 127.0.0.1:18761 -t public src/dev-router.php`

生产：将 `config/local.example.php` 复制为 `config/local.php`。设置 PHP-FPM 用户可写私有 `var/` 目录。程序自动建表，无需 MySQL。首次管理员凭据在私有 `var/bootstrap-admin.json`，不要提交 Git。

## 数据保护
`var/app.sqlite`、`var/key`、会话、日志、初始密码与 `config/local.php` 不进 Git。升级仅更新代码，不能覆盖或清空运行数据。数据库与密钥需一起安全备份。每天通过计划任务执行 `php bin/maintain.php`。

生产地域默认仅韩国，国家信息只信任来自官方 Cloudflare 网段的请求头。需要 Cloudflare IP Geolocation 与 HTTPS。正式接收由页面配置 `enabled` 控制；运营主体及联系邮箱为空不再拦截表单。后台与管理员预览不按国家阻断。

## 检查
`python3 tests/smoke.py`

仅使用两张非露骨参考图片；运营者仍须确认素材授权及适用隐私、广告要求。没有第三方表单追踪或审核规避机制。未经大流量压测。

## 后台入口
后台入口由私有 `config/local.php` 的 `backoffice_path` 设置，默认 `/office`。入口同时处理登录和工作台；预览为 `<入口>/preview`，管理 API 为 `<入口>/api`。旧 `admin.php`、`login.php`、`preview.php`、`api.php` 不再作为外部入口。前台地址仍为 `/`。更改地址不能代替账号验证。

Nginx 在该站点 server 块中包含 `config/nginx-routes.conf.example` 对应的 try_files 规则。部署前检查是否已有 location /，避免重复。`config/local.php` 保持在公开目录之外，不提交 Git。

## 排版维护
后台仅提供页面预览，不再提供页面编辑或发布按钮。排版、定位、手机适配和上线步骤见 [排版修改说明](排版修改说明.md)。

## 接收与访问统计
正式接收开启后，合规字段校验通过的表单直接入库；显式暂停时返回 503 暂停提示。后台“访问数据”按 IP 去重，并在表单成功入库后标记“已填写”；后台及预览不计数，功能启用前的浏览不补算。

回归检查：`python3 tests/visits.py`、`python3 tests/receiving.py`。两者都使用临时数据，不写正式库。

广告到站统计：前台 `/` 的 GET/HEAD 在访问策略执行前记录，所有地区、未知国家、桌面、广告扫描和预取请求都计数；同一 IP 重复访问增加浏览次数，独立 IP 去重。后台、预览、API、静态资源和 404 不计数。IP 继续 HMAC 去重；新访问的完整 IP 加密保存，仅登录后台可查看，旧记录只有脱敏 IP 时保持脱敏显示。统计代表到达源站的请求，不保证是真人点击；被 CDN/WAF 在源站前拦截或直接缓存响应的请求无法由本应用记录，需要在 CDN 侧另行查看。

访问明细展示与参考 landing 后台一致：中文国家/设备、系统/浏览器、省市（仅可信 CDN 头提供时）、完整 IP（加密存储后经管理员接口解密）及北京时间。历史缺失字段不补造，不调用外部定位接口；实际数据库统计分日仍使用韩国时区。

## 版本管理与目录整理
本目录是韩国落地页唯一维护的源码工作区，版本管理和代码回退以 Git 提交为准，不再保留平行交付目录、BASELINE / MODIFIED_FILE 文件夹或回滚测试副本。

- 源码、测试、配置示例及 `docs/` 部署文档纳入 Git；`docs/部署说明.md` 中的上线记录仅代表其注明日期，不是当前线上状态保证。
- `var/`、`config/local.php` 和参考原稿保留本地，不纳入公开代码提交；本次整理未改动这些内容。
- 已删除的历史副本保存在仅本地的 Git 引用 `refs/local-cleanup/kr-20261224-193047` 中，归档树的 `project/` 和 `delivery/` 分别对应原项目与旧交付目录；不会随普通分支推送上传。可用 `git show-ref` 查看。
- 版本检查：`git status`、`git log --oneline`；修改前先看差异，提交前运行测试。线上更新、推送、发布需另行执行，本地提交不等于已部署。
