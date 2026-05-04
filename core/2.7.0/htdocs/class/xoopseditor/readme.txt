xoopseditor مجموعه ای از ویراستاران را برای XOOPS فراهم می کند

:

1 فایل‌های xoops_version.php را در زیر /xoopseditor/ بررسی کنید تا مطمئن شوید که جدیدتر از فایل‌های فعلی شما هستند.

2 آپلود /xoopseditor/ در /XOOPS/class/ => /XOOPS/class/xoopseditor/:
  XOOPS/class/xoopseditor/dhtmlext
  XOOPS/class/xoopseditor/dhtmltextarea
  XOOPS/class/xoopseditor/fckeditor
  XOOPS/class/xoopseditor/koivi
  XOOPS/class/xoopseditor/textarea
  XOOPS/class/xoopseditor/tinymce

3 تنظیمات برگزیده را در صورت لزوم پیکربندی کنید
3.1 ./dhtmlext(all editors)/language/: فایل زبان محلی خود را بر اساس english.php بسازید
3.3 ./dhtmlext(همه ویرایشگرها)/editor_registry.php: تنظیمات را برای ویرایشگر تنظیم کنید: سفارش - ترتیب نمایش در مواردی که انتخاب ویرایشگر استفاده می شود، 0 برای غیرفعال کردن. nohtml - برای نحو غیر html کار می کند
3.3 ./FCKeditor/module/: در صورت نیاز به مجوزهای آپلود خاص ماژول، گزینه های ذخیره سازی و ویرایشگر، فایل ها را در پوشه های ماژول ها کپی کنید.
3.3.1 ./FCKeditor/module/fckeditor.config.js: برای گزینه های ویرایشگر، معمولاً نیازی به تغییر آن ندارید
3.3.2 ./FCKeditor/module/fckeditor.connector.php: برای تعیین پوشه برای مرور فایل (و ذخیره سازی بارگذاری) => XOOPS/uploads/XOOPS_FCK_FOLDER/، پوشه باید به صورت دستی ایجاد شود.
3.3.3./FCKeditor/module/fckeditor.upload.php: مجوز آپلود و فضای ذخیره‌سازی بارگذاری را مشخص کنید
3.4 XOOPS/uploads/fckeditor/: برای ایجاد پوشه در صورت فعال بودن FCKeditor، برای آپلودهایی از جایی که پوشه آپلود مشخص نشده است استفاده می‌شود.
3.5 ./tinymce/tinymce/jscripts/: فایل‌های زبان محلی خود را از http://tinymce.moxiecode.com/language.php دانلود کنید

4 نام فایل‌ها را بررسی کنید: برای سیستم حساس به حروف کوچک و بزرگ نام فایل، مطمئن شوید که نام فایل‌ها به معنای واقعی کلمه درست است، یعنی «FCKeditor» با «fckeditor» یکسان نیست.

5 برای راهنمای توسعه /xoopseditor/sampleform.inc.php را بررسی کنید
