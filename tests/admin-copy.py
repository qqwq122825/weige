#!/usr/bin/env python3
from pathlib import Path
p=Path(__file__).resolve().parents[1]
s='\n'.join((p/f).read_text() for f in ['public/admin.php','public/login.php','public/assets/admin.js'])
for text in ['每一条线索，都值得被保护','每一条咨询，都有迹可循','个人信息加密存储','更专注的页面','A LITTLE MORE HUMAN','WELCOME BACK','WORKSPACE OVERVIEW','PAGE STUDIO','少一点暴露','把页面，调整成你的样子','先看看，访客将看到什么','AES-256-GCM','CSRF 校验','填写本地演示表单后']:
 assert text not in s, text
for marker in ['id="app"','id="logout"','data-view="leads"','data-view="access"','csrf-token']:
 if marker=='csrf-token':assert marker in (p/'public/assets/admin.js').read_text()
 else:assert marker in (p/'public/admin.php').read_text(),marker
assert 'seal(' in (p/'src/bootstrap.php').read_text()
assert 'password_verify' in (p/'public/login.php').read_text()
print('PASS admin copy: 0 promotional/technical slogans; controls and authentication retained')

assert 'data-view="editor"' not in (p/'public/admin.php').read_text()
assert 'publish-top' not in s
assert "if(view==='editor')" not in (p/'public/assets/admin.js').read_text()
print('PASS preview only: no page editor or publish controls')
