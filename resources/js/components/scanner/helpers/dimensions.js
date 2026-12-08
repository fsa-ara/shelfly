export const getRect = (element) => {
    return element.getBoundingClientRect();
};

export const getDimension = (element) => {
    const rect = getRect(element);

    return {
        w: rect.width,
        h: rect.height,
        t: rect.top,
        r: rect.right,
        b: rect.bottom,
        l: rect.left,
    };
};

export const getMediaDim = (element) => {
    return getDimension(element);
};

export const getAreaDim = (elA, elB) => {
    const dimA = getDimension(elA);
    const dimB = getDimension(elB);

    return {
        ...dimB,
        t: dimB.t - dimA.t,
        b: dimB.b - dimA.t,
        rad: 32,
    };
};
