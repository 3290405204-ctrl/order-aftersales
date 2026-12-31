# 订单售后管理系统

这是一个用 PHP 和 PostgreSQL 写的内部业务系统，用来处理销售订单、收款发货、售后工单、客户档案和商品库存。

## 环境

- PHP 8，并打开 `pgsql` 扩展
- PostgreSQL

## 安装

1. 创建数据库：

```sql
CREATE DATABASE bizops;
```

2. 导入表结构和演示数据：

```bash
psql -U postgres -d bizops -f sql/install.sql
```

3. 复制配置文件，并改成你自己的数据库账号：

```bash
copy config.example.php config.php
```

Linux / macOS 可以用：

```bash
cp config.example.php config.php
```

4. 在项目目录启动：

```bash
php -S localhost:8080
```

浏览器打开 `http://localhost:8080/`。

## 演示账号

| 角色 | 账号 | 密码 |
| --- | --- | --- |
| 管理员 | admin | admin |
| 销售 | xiaoshou | 123456 |
| 售后 | shouhou | 123456 |
| 财务 | caiwu | 123456 |

这些账号只用于本地演示，正式使用前请改掉。

## 目录说明

- `login.php` 登录
- `dashboard.php` 工作台
- `orders.php` 销售订单
- `payments.php` 收款记录
- `tickets.php` 售后工单
- `customers.php` 客户档案
- `products.php` 商品库存
- `report.php` 经营统计
- `staff.php` 员工账号
- `logs.php` 操作日志
- `sql/install.sql` 建库脚本

## 开源协议

MIT
