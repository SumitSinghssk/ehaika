/*
 * Shrinks large photos in the browser before upload so they fit the server's
 * 2 MB / JPG-PNG-WebP rule (ImageController). Phone photos are often 3–8 MB.
 * If the browser cannot decode the file, the original is returned unchanged
 * and the server's validation message is shown instead.
 */
const MAX_BYTES = 1.9 * 1024 * 1024;
const MAX_SIDE = 2400;
const ACCEPTED = ['image/jpeg', 'image/png', 'image/webp'];

function canvasToBlob(canvas, type, quality) {
    return new Promise((resolve) => canvas.toBlob(resolve, type, quality));
}

export async function prepareImageForUpload(file) {
    if (!file || !file.type?.startsWith('image/') || file.type === 'image/svg+xml' || file.type === 'image/gif') return file;
    if (ACCEPTED.includes(file.type) && file.size <= MAX_BYTES) return file;

    let bitmap;
    try {
        bitmap = await createImageBitmap(file);
    } catch {
        return file;
    }

    const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(bitmap.width * scale);
    canvas.height = Math.round(bitmap.height * scale);
    canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
    bitmap.close?.();

    // PNGs may need transparency (logos), so keep them in WebP; photos go to JPEG.
    const type = file.type === 'image/png' || file.type === 'image/webp' ? 'image/webp' : 'image/jpeg';
    const ext = type === 'image/webp' ? 'webp' : 'jpg';

    let blob = null;
    for (const quality of [0.86, 0.78, 0.68, 0.58]) {
        blob = await canvasToBlob(canvas, type, quality);
        if (blob && blob.size <= MAX_BYTES) break;
    }
    if (!blob) return file;

    const name = (file.name.replace(/\.[^.]+$/, '') || 'image') + '.' + ext;

    return new File([blob], name, { type, lastModified: Date.now() });
}

window.prepareImageForUpload = prepareImageForUpload;
