<?php
/**
 * DebugBar Module - Main Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              trabis <lusopoemas@gmail.com>
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: fa

define('_MD_DEBUGBAR_DEBUG', 'اشکال‌زدایی');
define('_MD_DEBUGBAR_INCLUDED_FILES', 'فایل‌های گنجانده‌شده');
define('_MD_DEBUGBAR_PHP_VERSION', 'نسخه php');
define('_MD_DEBUGBAR_NONE', 'هیچ‌کدام');
define('_MD_DEBUGBAR_ERRORS', 'خطاها');
define('_MD_DEBUGBAR_DEPRECATED', 'منسوخ‌شده');
define('_MD_DEBUGBAR_QUERIES', 'پرس‌وجوها');
define('_MD_DEBUGBAR_BLOCKS', 'بلوک‌ها');
define('_MD_DEBUGBAR_EXTRA', 'اضافی');
define('_MD_DEBUGBAR_TIMERS', 'تایمرها');
define('_MD_DEBUGBAR_TIMETOLOAD', '%s برای بارگذاری %s ثانیه طول کشید.');
define('_MD_DEBUGBAR_TOTAL', 'مجموع');
define('_MD_DEBUGBAR_NOT_CACHED', 'کش نشده');
define('_MD_DEBUGBAR_CACHED', 'کش‌شده (هر %s ثانیه بازتولید می‌شود)');

// Value display labels (Smarty/DebugBar panels)
define('_MD_DEBUGBAR_EMPTY_STRING', '(رشته خالی)');
define('_MD_DEBUGBAR_NULL', 'NULL');
define('_MD_DEBUGBAR_BOOL_TRUE', 'bool TRUE');
define('_MD_DEBUGBAR_BOOL_FALSE', 'bool FALSE');

// Extra panel labels
define('_MD_DEBUGBAR_DATABASE_QUERIES', 'پرس‌وجوهای پایگاه داده');
define('_MD_DEBUGBAR_MEMORY_USAGE', 'مصرف حافظه');
define('_MD_DEBUGBAR_QUERY_SUMMARY', 'پرس و جو %d');
define('_MD_DEBUGBAR_QUERY_DUPLICATES', '(%d تکراری)');
define('_MD_DEBUGBAR_BYTES', '%s بایت');
define('_MD_DEBUGBAR_DB_VERSION', '%s نسخه');

// Query error formatting
define('_MD_DEBUGBAR_QUERY_ERROR', '-- شماره خطا: %s پیام خطا: %s');
define('_MD_DEBUGBAR_QUERY_ERROR_RAY', "
-- خطای #%s: %s");

// Ray labels
define('_MD_DEBUGBAR_RAY_EXCEPTION', 'استثنا');
define('_MD_DEBUGBAR_RAY_QUERY', 'درخواست #%d');
define('_MD_DEBUGBAR_RAY_DUP', '[DUP x%d]');
define('_MD_DEBUGBAR_RAY_SLOW', 'آهسته');
define('_MD_DEBUGBAR_RAY_BLOCK_CACHED', 'مسدود کردن (در حافظه پنهان %ds)');
define('_MD_DEBUGBAR_RAY_BLOCK_NOT_CACHED', 'مسدود کردن (در حافظه پنهان)');
define('_MD_DEBUGBAR_RAY_DUMP', 'خالی کردن');
define('_MD_DEBUGBAR_RAY_TEMPLATE_CONTEXT', 'زمینه قالب');
define('_MD_DEBUGBAR_RAY_NO_VARS', '(بدون متغیر قالب)');
define('_MD_DEBUGBAR_RAY_VARS_COUNT', '%s (%d vars)');

// Install error messages
define('_MD_DEBUGBAR_ERR_DIR_CREATE', 'دایرکتوری "modules/debugbar/%s" ایجاد نشد');
define('_MD_DEBUGBAR_ERR_DIR_COPY', 'در طول کپی دارایی، فهرست راهنمای "%s" ایجاد نشد');
