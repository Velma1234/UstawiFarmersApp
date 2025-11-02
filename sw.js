const staticCacheName ='site-static';
const assets= [
    'Farmers/welcome.php',
    'Farmers/farmers.css',
    'Farmers/weather.php',
    'Farmers/planting.php',
    'Farmers/market.php',
    'Farmers/profile.php',
    'Farmers/weather.js',
    'js/app.js',
    'Images/logo.png',
    'Images/farmBG.jpg',
    'Images/planting.png',
    'Images/marketpricesimg.png',
    'Images/ustawimage.png',
    'Images/ustawiWeatherImage.png',
    'Images/aboutBG.jpg'
];

//install event
self.addEventListener('install',evt =>{
    // console.log('ServiceWorker has been installed');
//caching data for offline mode
evt.waitUntil(
    caches.open(staticCacheName).then(cache=>{
    console.log('caching shell assets');
    cache.addAll(assets)
})
)

});

//activating serviceworker event
self.addEventListener('activate', evt =>{
    // console.log('Service worker has been activated');
});

//fetch event
self.addEventListener('fetch',evt=>{
// console.log('fetch event',evt);
evt.respondWith(
    caches.match(evt.request).then(cacheRes =>{
        return cacheRes || fetch(evt.request);
    })
)
});



