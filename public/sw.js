const CACHE_NAME = "sadat-cache-v1";

// ✅ الملفات التي سيتم تخزينها مؤقتًا (Offline)
const urlsToCache = [
  "/",
  "/manifest.json",
  "/backend/js/jquery-3.7.0.min.js",

  // CSS الرئيسية
  "/backend/css-rtl/bootstrap.css",
  "/backend/css-rtl/bootstrap-extended.css",
  "/backend/css-rtl/colors.css",
  "/backend/css-rtl/components.css",
  "/backend/css-rtl/custom-rtl.css",
  "/backend/assets/css/style-rtl.css",

  // أيقونات
  "/icons/icon.png",
  "/icons/icon-192.png",
  "/icons/icon-512.png"
];

// 🧱 تثبيت Service Worker وتخزين الملفات
self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(urlsToCache);
    })
  );
});

// 🔄 جلب الملفات من الكاش أو الإنترنت عند الحاجة
self.addEventListener("fetch", (event) => {
  event.respondWith(
    caches.match(event.request).then((response) => {
      return response || fetch(event.request);
    })
  );
});

// 🧹 حذف الكاش القديم عند التحديث
self.addEventListener("activate", (event) => {
  const cacheWhitelist = [CACHE_NAME];
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((name) => {
          if (!cacheWhitelist.includes(name)) {
            return caches.delete(name);
          }
        })
      );
    })
  );
});
