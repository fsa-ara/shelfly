export const viewBox = (w, h) => `0 0 ${w} ${h}`;

export const shape = (w, h) => [`M0 0`, `H${w}`, `V${h}`, `H0`, `Z`];

export const cutout = (rad, t, r, b, l) => [`M${l + rad} ${t}`, `H${r - rad}`, `A${rad} ${rad} 0 0 1 ${r} ${t + rad}`, `V${b - rad}`, `A${rad} ${rad} 0 0 1 ${r - rad} ${b}`, `H${l + rad}`, `A${rad} ${rad} 0 0 1 ${l} ${b - rad}`, `V${t + rad}`, `A${rad} ${rad} 0 0 1 ${l + rad} ${t}`, `Z`];

export const corners = (rad, t, r, b, l) => [`M${l} ${t + rad}`, `A${rad} ${rad} 0 0 1 ${l + rad} ${t}`, `M${r - rad} ${t}`, `A${rad} ${rad} 0 0 1 ${r} ${t + rad}`, `M${r} ${b - rad}`, `A${rad} ${rad} 0 0 1 ${r - rad} ${b}`, `M${l + rad} ${b}`, `A${rad} ${rad} 0 0 1 ${l} ${b - rad}`];
