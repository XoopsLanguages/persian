<?php
/**
 * DebugBar Module - Module Info Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: fa

define('_MI_DEBUGBAR_NAME', 'DebugBar');
define('_MI_DEBUGBAR_DSC', 'گزارش خطا و تحلیل عملکرد با استفاده از PHP DebugBar');

define('_MI_DEBUGBAR_ENABLE', 'نمایش DebugBar');
define('_MI_DEBUGBAR_SMARTYDEBUG', 'فعال‌سازی Debug اسمارتی');
define('_MI_DEBUGBAR_FILESDEBUG', 'فعال‌سازی تب فایل‌های گنجانده‌شده');
define('_MI_DEBUGBAR_FILESDEBUG_DSC', 'نمایش تمام فایل‌های PHP بارگذاری‌شده در طول درخواست');
define('_MI_DEBUGBAR_SLOWQUERY', 'آستانه پرس‌وجوی کند (ثانیه)');
define('_MI_DEBUGBAR_SLOWQUERY_DSC', 'پرس‌وجوهای کندتر از این با رنگ قرمز مشخص می‌شوند (مثلاً 0.05 = 50ms)');

define('_MI_DEBUGBAR_QUERYMODE',      'ثبت پرس‌وجوها');
define('_MI_DEBUGBAR_QUERYMODE_DSC',  'همه پرس‌وجوها یا فقط کندها و خطاها');
define('_MI_DEBUGBAR_QUERYMODE_ALL',  'همه پرس‌وجوها');
define('_MI_DEBUGBAR_QUERYMODE_SLOW', 'فقط کند و خطا');

define('_MI_DEBUGBAR_RAY_ENABLE', 'فعال‌سازی یکپارچگی Ray');
define('_MI_DEBUGBAR_RAY_ENABLE_DSC', 'ارسال داده‌های اشکال‌زدایی به اپلیکیشن Ray');

define('_MI_DEBUGBAR_ADMENU1', 'خانه');
define('_MI_DEBUGBAR_MENU_ABOUT', 'درباره');

//Help
\define('_MI_DEBUGBAR_DIRNAME', basename(dirname(__DIR__, 2)));
\define('_MI_DEBUGBAR_HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
\define('_MI_DEBUGBAR_BACK_2_ADMIN', 'بازگشت به مدیریت ');
\define('_MI_DEBUGBAR_OVERVIEW', 'نمای کلی');

//help multipage
\define('_MI_DEBUGBAR_DISCLAIMER', 'سلب مسئولیت');
\define('_MI_DEBUGBAR_LICENSE', 'مجوز');
\define('_MI_DEBUGBAR_SUPPORT', 'پشتیبانی');
