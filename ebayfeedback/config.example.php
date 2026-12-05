<?php
/**
 * config.example.php — 配置模板（消毒版）
 *
 * 由原 config.php 脱敏改写而来：只保留变量与常量的结构，
 * 所有账号、密钥、令牌与数据库口令均已替换为占位符。
 * 使用时复制为 config.php 并填入自己的凭据；切勿把填好真实值的
 * config.php 提交到任何公开仓库。
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

date_default_timezone_set('America/Los_Angeles');

// ---- eBay API 凭据（eBay Developer Program 申请） ----
$ebayDEVID = 'YOUR_EBAY_DEVID';
$ebayAppID = 'YOUR_EBAY_APP_ID';
$ebayCertID = 'YOUR_EBAY_CERT_ID';
$ebayToken = 'YOUR_EBAY_TOKEN';

// ---- Twitter API 凭据 ----
$tw_consumer_key = 'YOUR_TWITTER_CONSUMER_KEY';
$tw_consumer_secret = 'YOUR_TWITTER_CONSUMER_SECRET';
$tw_user_token = 'YOUR_TWITTER_USER_TOKEN';
$tw_user_secret = 'YOUR_TWITTER_USER_SECRET';

// ---- Facebook API 凭据 ----
$fbApId = 'YOUR_FACEBOOK_APP_ID';
$fbAppSecret = 'YOUR_FACEBOOK_APP_SECRET';

// eBay Trading API 公开端点（非凭据）
$ebayServerURL = 'https://api.ebay.com/ws/api.dll';

// ---- 路径常量（按原项目结构保留定义方式，子目录名为示例） ----
define('TEXT_TOOL_PATH', dirname(__FILE__) . '/');
define('TEXT_TOOL_TMP_PATH', TEXT_TOOL_PATH . 'tmp/');
define('TEXT_TOOL_ORG_PATH', TEXT_TOOL_TMP_PATH . 'original/');
define('TEXT_TOOL_PRV_PATH', TEXT_TOOL_TMP_PATH . 'preview/');
define('TEXT_TOOL_TEXT_PATH', TEXT_TOOL_TMP_PATH . 'text/');
define('EBAY_IMAGES_PATH', dirname(__FILE__) . '/ebay_images/');
define('TEXT_TOOL_TEXTEFFECT_PATH', TEXT_TOOL_PATH . 'texteffect/');

set_include_path(TEXT_TOOL_PATH . 'lib/' . PATH_SEPARATOR . get_include_path());

// ---- 数据库连接（ADOdb） ----
define('DATABASE_HOST', 'localhost');
define('DATABASE_USER', 'YOUR_DB_USER');
define('DATABASE_PASS', 'YOUR_DB_PASSWORD');
define('DATABASE_NAME', 'YOUR_DB_NAME');

include_once(dirname(__FILE__) . '/lib/adodb5/adodb.inc.php');

$db = ADONewConnection('mysql'); // 例：'mysql' 或 'postgres'

$db->Connect(DATABASE_HOST, DATABASE_USER, DATABASE_PASS, DATABASE_NAME);
