const base = import.meta.env.BASE_URL || '/';

export const basePath = base === '/' ? '' : base.replace(/\/$/, '');

export const toPath = (path) => `${basePath}${path}`;

export const toAsset = (path) => `${base}${path.replace(/^\//, '')}`;
