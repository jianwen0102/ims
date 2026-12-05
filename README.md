# IMS — eBay 卖家消息与纠纷管理系统

2014–2015 年的个人项目。当时为自己的 eBay 跨境电商店铺自研的一套卖家后台小工具，把分散在 eBay / PayPal 后台的消息、评价、纠纷和订单数据拉到本地整合处理，减少每天在多个后台之间来回切换的人工操作。

> 本仓为公开展示用的**消毒版**：已移除全部账号、密钥与业务数据（见文末说明）。历史项目，不再维护，仅作归档展示。

## 功能

- **站内信 / 消息整合**：通过 eBay API 下载买家消息，整合到本地统一查看处理。
- **买家评价拉取与评价图片生成**：拉取店铺评价（Feedback），把评价内容渲染成图片，可同步发布到 Facebook / Twitter 展示好评。
- **纠纷 case 处理**：拉取并本地存储 eBay 纠纷案件（cases），跟踪状态、回应截止时间与处理结果。
- **订单处理**：拉取已完成订单并整理导出。
- **PayPal 报表导入**：导入 PayPal 交易报表 CSV，与订单、客户数据做本地汇总，并可导出 CSV 报表。

## 技术栈

- **语言 / 环境**：PHP 5.4、MySQL 5.1
- **接口**：eBay Trading API（XML over HTTPS）；PayPal 报表为 CSV 文件导入
- **第三方库**（原项目引用，**未随本仓附带**，需要时请到各自官方渠道获取）：
  - ADOdb（数据库抽象层，BSD / LGPL）
  - tmhOAuth（Twitter OAuth 客户端，Apache-2.0，作者 Matt Harris）
  - Facebook PHP SDK（Facebook 官方旧版 SDK）

## 目录结构

```
.
├── README.md
└── ebayfeedback/
    ├── config.example.php   # 配置模板（原 config.php 的脱敏版，复制为 config.php 后填入自己的凭据）
    ├── scheme.sql           # 数据库表结构（5 张表，无任何数据）
    ├── index.php            # 工具入口页
    ├── feedback.php         # 评价拉取并生成评价图片
    ├── feedback_store.php   # 评价数据入库
    ├── feedback_csv.php     # 评价报表下载
    ├── cases.php            # 纠纷 case 拉取
    ├── cases_store.php      # 纠纷 case 入库与处理
    ├── complete_orders.php  # 已完成订单处理
    ├── import_paypal.php    # PayPal 报表导入
    ├── export_csv.php       # 客户 / 订单报表导出
    ├── fb_login.php         # Facebook 登录授权
    ├── send.php             # 评价图片发布到 Twitter / Facebook
    └── send_1.php           # 评价图片发布（Facebook 路径）
```

数据库表（见 `scheme.sql`）：`feedbacks`（评价）、`cases`（纠纷）、`customer_reports`（客户报表）、`paypal_reports`（PayPal 报表）、`orders`（订单）。

## 消毒说明

为公开展示，本仓在原项目基础上做了以下处理：

- 原始配置文件 `config.php` 不入库，改为 `config.example.php`，其中 eBay / Twitter / Facebook 的全部凭据与数据库口令均已替换为占位符；
- 账号清单、API 令牌文件已移除；
- 全部业务数据已移除：PayPal 交易记录、客户信息等 CSV、数据库转储均不包含在本仓内；`scheme.sql` 只保留建表结构，没有任何数据行；
- 第三方库目录 `lib/` 未随仓附带（见上方技术栈说明）；
- eBay / PayPal 官方 API 文档未随仓附带。

## 状态

历史归档项目（2014–2015），依赖的 eBay / Facebook / Twitter 接口早已变更，代码仅供回顾当年的实现思路，不保证可直接运行。不再维护。
