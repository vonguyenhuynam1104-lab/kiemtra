const { getDefaultConfig } = require('@expo/metro-config');

/** @type {import('expo/metro-config').MetroConfig} */
const config = getDefaultConfig(__dirname);

// 1. Thêm định dạng 'wasm' vào danh sách các tệp tĩnh (Assets)
// Điều này giúp Metro nhận diện được tệp wa-sqlite.wasm trong expo-sqlite
if (!config.resolver.assetExts.includes('wasm')) {
  config.resolver.assetExts.push('wasm');
}

// 2. Thêm COEP và COOP headers cho development server để hỗ trợ SharedArrayBuffer (bắt buộc cho Web SQLite)
config.server = config.server || {};
config.server.enhanceMiddleware = (middleware) => {
  return (req, res, next) => {
    res.setHeader('Cross-Origin-Embedder-Policy', 'credentialless');
    res.setHeader('Cross-Origin-Opener-Policy', 'same-origin');
    return middleware(req, res, next);
  };
};

module.exports = config;
