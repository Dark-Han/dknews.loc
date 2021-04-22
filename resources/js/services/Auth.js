
function ifLocalStorageHaveTokenRedirectToAdminPage(router) {
    const currentLink=window.location.href;
    if (currentLink.indexOf('register')>0){
        return;
    }

    const token = localStorage.getItem('authToken');
    if (token) {
        axios.defaults.headers.common['Authorization'] = token;
        router.push('/admin')
    }
}

 function unAuthorizedApiResponseGlobalHandler(router) {
    axios.interceptors.response.use(function (response) {
        return response;
    }, function (error) {
        if (401 === error.response.status) {
            localStorage.removeItem('authToken');
            router.push('/login');
        } else {
            return Promise.reject(error);
        }
    });
}

export {ifLocalStorageHaveTokenRedirectToAdminPage,unAuthorizedApiResponseGlobalHandler}