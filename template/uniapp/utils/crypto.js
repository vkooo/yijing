import env from "../env";
import crypto from "crypto";
import logger from './logger';

// 1. 生成随机字符串 (Nonce)
function generateNonce(length = 16) {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let result = '';
    for (let i = 0; i < length; i++) {
        result += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return result;
}

function isPlainObject(value) {
    if (Object.prototype.toString.call(value) !== "[object Object]") {
        return false;
    }

    const proto = Object.getPrototypeOf(value);
    return proto === Object.prototype || proto === null;
}

// 2. 统一签名数据类型
// 规则：
// - 所有标量统一转字符串
// - Date 统一转 ISO 字符串
// - undefined / null / NaN / Infinity / 空数组 / 空对象 统一转空字符串
// - 数组洞位补空字符串，避免 [1,,3] 在不同运行时表现不一致
// - 函数 / Symbol / 不可序列化对象统一降级为空字符串
function normalizeScalar(value) {
    if (value === undefined || value === null || value === "") {
        return "";
    }

    if (value instanceof Date) {
        const time = value.getTime();
        return Number.isNaN(time) ? "" : value.toISOString();
    }

    if (typeof value === "string") {
        return value;
    }

    if (typeof value === "number") {
        return Number.isFinite(value) ? String(value) : "";
    }

    if (typeof value === "boolean") {
        return value ? "true" : "false";
    }

    if (typeof value === "bigint") {
        return value.toString();
    }

    if (typeof value === "function" || typeof value === "symbol") {
        return "";
    }

    return String(value);
}

function normalizeData(value) {
    if (value === undefined || value === null || value === "") {
        return "";
    }

    if (value instanceof Date) {
        return normalizeScalar(value);
    }

    if (Array.isArray(value)) {
        if (value.length === 0) return "";
        return Array.from({ length: value.length }, (_, index) => normalizeData(value[index]));
    }

    if (isPlainObject(value)) {
        const keys = Object.keys(value);
        if (keys.length === 0) return "";

        const result = {};
        keys.forEach((key) => {
            result[key] = normalizeData(value[key]);
        });
        return result;
    }

    if (typeof value === "object") {
        return "";
    }

    return normalizeScalar(value);
}

// 3. 字典排序
function sortObjectKeys(obj) {
    if (typeof obj !== "object" || obj === null) return obj;

    if (Array.isArray(obj)) {
        return obj.map((item) => sortObjectKeys(item));
    }

    const sortedKeys = Object.keys(obj).sort();
    const newObj = {};
    for (const key of sortedKeys) {
        newObj[key] = sortObjectKeys(obj[key]);
    }
    return newObj;
}

// 4. 格式化 Request Body 并加入时间戳和随机数
function formatRequestBody(data, timestamp, nonce) {
    const cleanData = normalizeData(data);
    const sortedData = sortObjectKeys(cleanData);

    // 构造与后端 PHP 对应的 Payload
    const payload = {
        body: sortedData,
        nonce: String(nonce),
        timestamp: String(timestamp)
    };

    // 使用原生 JSON 序列化，默认紧凑无空格，完美对齐 PHP
    return JSON.stringify(payload);
}

export function normalizeRequestData(dataDict) {
    return sortObjectKeys(normalizeData(dataDict || {}));
}

function shouldStringifyNestedData(method = "GET", contentType = "application/json") {
    const upperMethod = String(method || "GET").toUpperCase();
    const lowerContentType = String(contentType || "application/json").toLowerCase();

    if (["GET", "DELETE", "HEAD"].includes(upperMethod)) {
        return true;
    }

    return !lowerContentType.includes("application/json");
}

function serializeNestedValue(value) {
    if (value === "" || value === null || value === undefined) {
        return "";
    }

    if (Array.isArray(value) || isPlainObject(value)) {
        return JSON.stringify(value);
    }

    return value;
}

export function prepareRequestData(dataDict, options = {}) {
    const normalizedData = normalizeRequestData(dataDict || {});
    const { method = "GET", contentType = "application/json" } = options;

    if (!shouldStringifyNestedData(method, contentType)) {
        return normalizedData;
    }

    if (Array.isArray(normalizedData)) {
        return JSON.stringify(normalizedData);
    }

    if (!isPlainObject(normalizedData)) {
        return normalizedData;
    }

    const result = {};
    Object.keys(normalizedData).forEach((key) => {
        result[key] = serializeNestedValue(normalizedData[key]);
    });
    return result;
}

// 5. 生成签名
function generateXSk(dataString) {
    const key = "vk666!*@#?.#@";
    const signString = dataString + key;
    
    return crypto
        .createHmac("sha256", env.cryptoSecret)
        .update(signString)
        .digest("hex");
}

/**
 * 【最终暴漏的方法】获取签名及所需的所有安全 Headers
 * @param {Object} dataDict 请求参数 (body 或 query)
 * @returns {Object} 包含签名、时间戳、随机数的 Headers 对象
 */
function getSignatureHeaders(dataDict) {
    const timestamp = Math.floor(Date.now() / 1000).toString();
    const nonce = generateNonce();

    const formattedData = formatRequestBody(dataDict || {}, timestamp, nonce);
	
	logger.group('🚨【前端待加密字符串】', () => {
	  console.log(formattedData);
	});
	
    const signature = generateXSk(formattedData);

    return {
        "VK-SK": signature,
        "VK-Timestamp": timestamp,
        "VK-Nonce": nonce
    };
}

export default getSignatureHeaders;