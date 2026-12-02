export const base = import.meta.env.BASE_URL
export const url = (p) => `${base}media/${p}`
export const file = (p) => `${base}${p}`
export const stock = (p) => `${base}stock/${p}`
export const brand = (p) => `${base}brand/${p}`
