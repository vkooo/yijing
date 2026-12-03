const CryptoJS = require('crypto-js');

class CryptUtil {
    constructor() {
        // 加密方式
        this.method = 'aes-256-cbc';
        // 默认 key
        this.key = 'rXhmgilkByCCSVW7rVtTIuuBN5eHNZVV/23hGuRibMw=';
    }
    encrypt(data) {
        if (typeof data === 'object') {
            data = JSON.stringify(data);
        }
        const key = CryptoJS.enc.Hex.parse(CryptoJS.SHA256(this.key).toString());
        const iv = CryptoJS.lib.WordArray.random(16);
        const encrypted = CryptoJS.AES.encrypt(data, key, {
            iv: iv,
            mode: CryptoJS.mode.CBC,
            padding: CryptoJS.pad.Pkcs7
        });
        const ivHex = iv.toString(CryptoJS.enc.Hex);
        const encryptedHex = encrypted.ciphertext.toString(CryptoJS.enc.Hex);
        const combinedHex = ivHex + encryptedHex;
        return CryptoJS.enc.Base64.stringify(CryptoJS.enc.Hex.parse(combinedHex));
    }

    decrypt(encryptedBase64) {
        const key = CryptoJS.enc.Hex.parse(CryptoJS.SHA256(this.key).toString()); 
        const encryptedBytes = CryptoJS.enc.Base64.parse(encryptedBase64);
        const encryptedHex = encryptedBytes.toString(CryptoJS.enc.Hex);
        const ivHex = encryptedHex.slice(0, 32);
        const encryptedDataHex = encryptedHex.slice(32); 
        const iv = CryptoJS.enc.Hex.parse(ivHex);
        const encryptedData = CryptoJS.enc.Hex.parse(encryptedDataHex);

        const decryptedBytes = CryptoJS.AES.decrypt(
            { ciphertext: encryptedData }, 
            key,
            { iv: iv, mode: CryptoJS.mode.CBC, padding: CryptoJS.pad.Pkcs7 } 
        );
        const decryptedText = decryptedBytes.toString(CryptoJS.enc.Utf8);
        return decryptedText;
    }
}

module.exports = CryptUtil;