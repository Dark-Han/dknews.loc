
let categoryIdsWithLng={
    kz:[72,23,81],
    en:[22],
    cn:[24]
};

function getLngFromCategoryId(categoryId) {
    for (let lng in categoryIdsWithLng){
        for(let i in categoryIdsWithLng[lng]){
            if(categoryIdsWithLng[lng][i]===categoryId){
                return lng;
            }
        }
    }
    return 'ru';
}

export {getLngFromCategoryId}