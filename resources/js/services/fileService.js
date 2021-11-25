
function isFileSizeMoreThanLimit(file) {
    const kilobyteLimit=1000000;
    if(Number(file.size)>kilobyteLimit){
        return true;
    }
    return false;
}

function getFileSizeInKilobyte(file){
    let fileSize=Number(file.size)/1000;
    return Math.trunc(fileSize);
}

export {isFileSizeMoreThanLimit,getFileSizeInKilobyte}