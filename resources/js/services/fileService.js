
function isFileSizeMoreThanLimit(file) {
    const limit=150000;
    if(Number(file.size)>limit){
        return true;
    }
    return false;
}

function getFileSizeInKilobyte(file){
    let fileSize=Number(file.size)/1000;
    return Math.trunc(fileSize);
}

export {isFileSizeMoreThanLimit,getFileSizeInKilobyte}