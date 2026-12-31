-- 订单售后管理系统 建库脚本
-- 先创建数据库：CREATE DATABASE bizops;
-- 再执行：psql -U postgres -d bizops -f sql/install.sql

CREATE TABLE customers (
	id SERIAL PRIMARY KEY,
	name VARCHAR(64) NOT NULL,
	phone VARCHAR(32),
	company VARCHAR(128),
	email VARCHAR(128),
	address VARCHAR(255),
	level VARCHAR(20) DEFAULT '普通',
	remark TEXT,
	created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE staff (
	id SERIAL PRIMARY KEY,
	username VARCHAR(64) NOT NULL UNIQUE,
	password VARCHAR(255) NOT NULL,
	display_name VARCHAR(64) NOT NULL,
	role VARCHAR(32) NOT NULL DEFAULT 'admin',
	phone VARCHAR(32),
	dept VARCHAR(32),
	status SMALLINT NOT NULL DEFAULT 1
);

CREATE TABLE products (
	id SERIAL PRIMARY KEY,
	sku VARCHAR(32) NOT NULL UNIQUE,
	name VARCHAR(128) NOT NULL,
	spec VARCHAR(128),
	unit VARCHAR(16) NOT NULL DEFAULT '件',
	price NUMERIC(12,2) NOT NULL,
	stock INTEGER NOT NULL DEFAULT 0,
	warn_stock INTEGER NOT NULL DEFAULT 5,
	status SMALLINT NOT NULL DEFAULT 1,
	remark TEXT,
	created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE orders (
	id SERIAL PRIMARY KEY,
	order_no VARCHAR(32) NOT NULL UNIQUE,
	customer_id INTEGER NOT NULL REFERENCES customers(id),
	sales_id INTEGER,
	product_name VARCHAR(128) NOT NULL,
	quantity INTEGER NOT NULL DEFAULT 1,
	amount NUMERIC(12,2) NOT NULL,
	freight NUMERIC(12,2) NOT NULL DEFAULT 0,
	paid_amount NUMERIC(12,2) NOT NULL DEFAULT 0,
	pay_method VARCHAR(32),
	status VARCHAR(32) NOT NULL,
	address VARCHAR(255),
	ship_company VARCHAR(64),
	ship_no VARCHAR(64),
	shipped_at TIMESTAMP,
	remark TEXT,
	created_at TIMESTAMP NOT NULL DEFAULT NOW(),
	updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE order_items (
	id SERIAL PRIMARY KEY,
	order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
	product_id INTEGER REFERENCES products(id),
	product_name VARCHAR(128) NOT NULL,
	spec VARCHAR(128),
	price NUMERIC(12,2) NOT NULL,
	quantity INTEGER NOT NULL,
	amount NUMERIC(12,2) NOT NULL
);

CREATE TABLE payments (
	id SERIAL PRIMARY KEY,
	pay_no VARCHAR(32) NOT NULL UNIQUE,
	order_id INTEGER NOT NULL REFERENCES orders(id),
	amount NUMERIC(12,2) NOT NULL,
	method VARCHAR(32) NOT NULL,
	remark TEXT,
	staff_id INTEGER,
	created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE tickets (
	id SERIAL PRIMARY KEY,
	ticket_no VARCHAR(32) NOT NULL UNIQUE,
	order_id INTEGER NOT NULL REFERENCES orders(id),
	customer_id INTEGER NOT NULL REFERENCES customers(id),
	type VARCHAR(32) NOT NULL,
	priority VARCHAR(16) NOT NULL,
	status VARCHAR(32) NOT NULL,
	title VARCHAR(128) NOT NULL,
	content TEXT,
	result TEXT,
	assignee_id INTEGER,
	contact_name VARCHAR(64),
	contact_phone VARCHAR(32),
	created_at TIMESTAMP NOT NULL DEFAULT NOW(),
	updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE ticket_logs (
	id SERIAL PRIMARY KEY,
	ticket_id INTEGER NOT NULL REFERENCES tickets(id) ON DELETE CASCADE,
	staff_id INTEGER,
	staff_name VARCHAR(64),
	action VARCHAR(64),
	content TEXT,
	created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE op_logs (
	id SERIAL PRIMARY KEY,
	staff_id INTEGER,
	staff_name VARCHAR(64),
	module VARCHAR(32),
	action VARCHAR(64),
	detail TEXT,
	ip VARCHAR(64),
	created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

-- 演示账号密码见 README
INSERT INTO staff(username, password, display_name, role, phone, dept, status) VALUES
('admin', '$2y$10$bUGFAy69loyB61yxAwBEHuPB8QAYAFDGwhwqIoLU5ds9QbkF1cdP6', '系统管理员', 'admin', '13800000001', '管理部', 1),
('xiaoshou', '$2y$10$7LmcQUICCTHgReSMxAUyD.Npf7BafLe2BD3g3buei8bWvRQzXbX8m', '张伟', 'sales', '13800000002', '销售部', 1),
('shouhou', '$2y$10$7LmcQUICCTHgReSMxAUyD.Npf7BafLe2BD3g3buei8bWvRQzXbX8m', '刘强', 'service', '13800000003', '售后部', 1),
('caiwu', '$2y$10$7LmcQUICCTHgReSMxAUyD.Npf7BafLe2BD3g3buei8bWvRQzXbX8m', '陈芳', 'finance', '13800000004', '财务部', 1);

INSERT INTO customers(company, name, phone, email, address, level, remark) VALUES
('华辰科技有限公司', '周明', '13900001111', 'zhouming@example.com', '深圳市南山区科技园', '重点', ''),
('青禾供应链有限公司', '吴倩', '13900002222', 'wuqian@example.com', '广州市天河区体育西路', '普通', ''),
('北辰设备股份', '郑浩', '13900003333', 'zhenghao@example.com', '东莞市松山湖', '普通', '');

INSERT INTO products(sku, name, spec, unit, price, stock, warn_stock, status, remark) VALUES
('SKU-WX-01', '屏蔽网线', '超五类 305米/箱', '箱', 680.00, 22, 5, 1, ''),
('SKU-SM-02', '仓储扫码枪', '有线 USB', '把', 350.00, 80, 10, 1, ''),
('SKU-JH-03', '工业交换机', '8口千兆', '台', 1280.00, 15, 3, 1, ''),
('SKU-YB-04', '售后延保服务', '一年', '份', 200.00, 999, 0, 1, '服务类商品，发货不扣库存'),
('SKU-BJ-05', '备件维修包', '常用备件套装', '套', 540.00, 4, 5, 1, '');

INSERT INTO orders(order_no, customer_id, sales_id, product_name, quantity, amount, freight, paid_amount, pay_method, status, address, remark) VALUES
('SO20261228001', 1, 2, '仓储扫码枪', 2, 700.00, 0, 700.00, '对公转账', 'completed', '深圳市南山区科技园', ''),
('SO20261231001', 2, 2, '屏蔽网线 等2种', 3, 1710.00, 20.00, 0, NULL, 'pending', '广州市天河区体育西路', '');

INSERT INTO order_items(order_id, product_id, product_name, spec, price, quantity, amount) VALUES
(1, 2, '仓储扫码枪', '有线 USB', 350.00, 2, 700.00),
(2, 1, '屏蔽网线', '超五类 305米/箱', 680.00, 2, 1360.00),
(2, 2, '仓储扫码枪', '有线 USB', 350.00, 1, 350.00);

INSERT INTO payments(pay_no, order_id, amount, method, remark, staff_id) VALUES
('SK20261228001', 1, 700.00, '对公转账', '', 4);

INSERT INTO tickets(ticket_no, order_id, customer_id, type, priority, status, title, content, result, assignee_id, contact_name, contact_phone) VALUES
('AS20261229001', 1, 1, 'repair', 'medium', 'processing', '扫码枪无法识别条码', '到货后扫码不稳定', '', 3, '周明', '13900001111');

INSERT INTO ticket_logs(ticket_id, staff_id, staff_name, action, content) VALUES
(1, 3, '刘强', '登记', '扫码枪无法识别条码'),
(1, 3, '刘强', '跟进', '已联系客户，准备寄修');
