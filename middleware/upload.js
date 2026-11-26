// =====================================================================
// Upload de imagens dos produtos (multer). As imagens ficam em public/uploads.
// =====================================================================
const multer = require('multer');
const path = require('path');

const armazenamento = multer.diskStorage({
  destination: (req, file, cb) => cb(null, path.join(__dirname, '..', 'public', 'uploads')),
  // nome único: data + número aleatório + extensão original (ex.: 1764150000000-123.jpg)
  filename: (req, file, cb) => cb(null, Date.now() + '-' + Math.round(Math.random() * 1000) + path.extname(file.originalname).toLowerCase()),
});

// só aceita imagens
function soImagens(req, file, cb) {
  const ok = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'].includes(file.mimetype);
  cb(ok ? null : new Error('Só são aceites imagens (jpg, png, webp, gif ou svg).'), ok);
}

module.exports = multer({ storage: armazenamento, fileFilter: soImagens, limits: { fileSize: 2 * 1024 * 1024 } }); // máximo 2 MB
