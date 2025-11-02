if('serviceWorker' in navigator){//  checks if  SW exists in the browser// checks of the browser supports Sw
    navigator.serviceWorker.register('../sw.js')
    //promise to deal with asynchronous tasks
    .then((reg)=> console.log('service worker registered successfully',reg))//takes in registration
    .catch((err)=>console.log('serviceworker not  registered',err));// if there is an error
}