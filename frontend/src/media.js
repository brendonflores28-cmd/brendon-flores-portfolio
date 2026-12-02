export const base = import.meta.env.BASE_URL
export const url = (p) => `${base}media/${p}`
export const file = (p) => `${base}${p}`
