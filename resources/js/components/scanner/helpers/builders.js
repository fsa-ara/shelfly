import { getAreaDim, getMediaDim } from './dimensions';
import { corners as drawCorners, cutout as drawCutout, shape as drawShape, viewBox as drawViewBox } from './draws';

const nsUri = 'http://www.w3.org/2000/svg';

export const buildScanner = (mediaElement, areaElement) => {
    const mediaDim = getMediaDim(mediaElement);
    const areaDim = getAreaDim(mediaElement, areaElement);

    const svg = buildSvg(mediaDim);
    const corners = buildCorners(areaDim);
    const overlay = buildOverlay(mediaDim, areaDim);

    svg.append(overlay, corners);

    mediaElement.append(svg);
};

const buildSvg = (dim) => {
    const { w, h } = dim;

    const viewBox = drawViewBox(w, h);

    const el = createElement('svg');

    el.setAttribute('viewBox', viewBox);

    return el;
};

const buildCorners = (dim) => {
    const { rad, t, r, b, l } = dim;

    const d = drawCorners(rad, t, r, b, l).join(' ');

    const el = createElement('path');

    el.setAttribute('d', d);
    el.setAttribute('fill', 'none');
    el.setAttribute('stroke', 'white');
    el.setAttribute('stroke-linecap', 'round');
    el.setAttribute('stroke-width', '2');

    return el;
};

const buildOverlay = (dimA, dimB) => {
    const { w, h } = dimA;
    const { rad, t, r, b, l } = dimB;

    const shape = drawShape(w, h);
    const cutout = drawCutout(rad, t, r, b, l);

    const d = shape.concat(cutout).join(' ');

    const el = createElement('path');

    el.setAttribute('d', d);
    el.setAttribute('fill', 'currentColor');
    el.setAttribute('fill-rule', 'evenodd');

    return el;
};

const createElement = (qName) => {
    return document.createElementNS(nsUri, qName);
};
