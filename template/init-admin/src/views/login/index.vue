<template>
  <div class="login-page">
    <div class="login-layout">
      <div class="login-banner">
        <div class="banner-mask"></div>
        <div class="banner-glow glow-one"></div>
        <div class="banner-glow glow-two"></div>
        <div class="banner-particles">
          <span class="particle particle-1"></span>
          <span class="particle particle-2"></span>
          <span class="particle particle-3"></span>
          <span class="particle particle-4"></span>
          <span class="particle particle-5"></span>
        </div>
        <div class="banner-content">
          <div class="brand-wrap">
            <img v-if="data.logo" :src="data.logo" class="brand-mark">
            <div>
              <div class="brand-name">{{ data.name }}</div>
              <div class="brand-desc">后台管理系统</div>
            </div>
          </div>

          <div class="banner-visual">
            <div class="visual-stage-scale">
              <div class="visual-stage">
              <div
                ref="purpleRef"
                class="character character-purple"
                :style="getPurpleStyle()"
              >
                <div class="eyes-wrap eyes-wrap-purple" :style="getPurpleEyesStyle()">
                  <span class="eye-ball" :class="{ blinking: isPurpleBlinking }">
                    <span class="pupil" :style="getPupilStyle('purpleRef', getPurpleForceLook(), 5)"></span>
                  </span>
                  <span class="eye-ball" :class="{ blinking: isPurpleBlinking }">
                    <span class="pupil" :style="getPupilStyle('purpleRef', getPurpleForceLook(), 5)"></span>
                  </span>
                </div>
              </div>
              <div
                ref="blackRef"
                class="character character-black"
                :style="getBlackStyle()"
              >
                <div class="eyes-wrap eyes-wrap-black" :style="getBlackEyesStyle()">
                  <span class="eye-ball eye-ball-sm" :class="{ blinking: isBlackBlinking }">
                    <span class="pupil pupil-sm" :style="getPupilStyle('blackRef', getBlackForceLook(), 4)"></span>
                  </span>
                  <span class="eye-ball eye-ball-sm" :class="{ blinking: isBlackBlinking }">
                    <span class="pupil pupil-sm" :style="getPupilStyle('blackRef', getBlackForceLook(), 4)"></span>
                  </span>
                </div>
              </div>
              <div
                ref="orangeRef"
                class="character character-orange"
                :style="getOrangeStyle()"
              >
                <div class="eyes-wrap eyes-wrap-orange" :style="getOrangeEyesStyle()">
                  <span class="bare-pupil" :style="getPupilStyle('orangeRef', getFrontForceLook(), 5)"></span>
                  <span class="bare-pupil" :style="getPupilStyle('orangeRef', getFrontForceLook(), 5)"></span>
                </div>
              </div>
              <div
                ref="yellowRef"
                class="character character-yellow"
                :style="getYellowStyle()"
              >
                <div class="eyes-wrap eyes-wrap-yellow" :style="getYellowEyesStyle()">
                  <span class="bare-pupil" :style="getPupilStyle('yellowRef', getFrontForceLook(), 5)"></span>
                  <span class="bare-pupil" :style="getPupilStyle('yellowRef', getFrontForceLook(), 5)"></span>
                </div>
                <span class="mouth" :style="getYellowMouthStyle()"></span>
              </div>
              </div>
            </div>
          </div>

          <div class="banner-footer">
            <a href="javascript:;" class="banner-link">Privacy Policy</a>
            <a href="javascript:;" class="banner-link">Terms of Service</a>
          </div>
        </div>
      </div>

      <div class="login-panel">
        <div class="login-card">
          <div class="login-header">
            <h3>{{ data.name }}</h3>
            <p>欢迎登录系统</p>
          </div>

          <el-form
            ref="loginForm"
            :model="loginForm"
            :rules="loginRules"
            class="login-form"
          >
            <el-form-item prop="account">
              <div class="field-label">账户</div>
              <el-input
                v-model="loginForm.account"
                type="text"
                auto-complete="off"
                placeholder="请输入账号"
                @focus="handleAccountFocus"
                @blur="handleAccountBlur"
              >
                <svg-icon slot="prefix" icon-class="user" class="el-input__icon input-icon" />
              </el-input>
            </el-form-item>

            <el-form-item prop="password">
              <div class="field-label">密码</div>
              <el-input
                v-model="loginForm.password"
                :type="passwordVisible ? 'text' : 'password'"
                auto-complete="off"
                placeholder="请输入密码"
                @focus="handlePasswordFocus"
                @blur="handlePasswordBlur"
                @keyup.enter.native="handleLogin"
              >
                <svg-icon slot="prefix" icon-class="password" class="el-input__icon input-icon" />
                <span
                  slot="suffix"
                  class="password-toggle"
                  :title="passwordVisible ? '隐藏密码' : '显示密码'"
                  @click="togglePasswordVisibility"
                >
                  <svg
                    v-if="passwordVisible"
                    viewBox="0 0 24 24"
                    class="password-toggle-icon"
                    aria-hidden="true"
                  >
                    <path
                      d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                    <circle
                      cx="12"
                      cy="12"
                      r="3.2"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                    />
                  </svg>
                  <svg
                    v-else
                    viewBox="0 0 24 24"
                    class="password-toggle-icon"
                    aria-hidden="true"
                  >
                    <path
                      d="M3 3l18 18"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                    />
                    <path
                      d="M10.5 6.4A11 11 0 0 1 12 6c6.5 0 10 6 10 6a17.6 17.6 0 0 1-3.2 3.8"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                    <path
                      d="M6.1 6.9C3.5 8.6 2 12 2 12s3.5 6 10 6c1.5 0 2.9-.3 4.1-.9"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    />
                  </svg>
                </span>
              </el-input>
            </el-form-item>

            <el-form-item prop="code" class="code-form-item">
              <div class="field-label">验证码</div>
              <div class="code-row">
                <el-input
                  v-model="loginForm.code"
                  auto-complete="off"
                  placeholder="请输入验证码"
                  @keyup.enter.native="handleLogin"
                >
                  <svg-icon slot="prefix" icon-class="validCode" class="el-input__icon input-icon" />
                </el-input>
                <div v-if="codeUrl" class="login-code" @click="getCode">
                  <img :src="codeUrl" class="login-code-img" />
                </div>
              </div>
            </el-form-item>

            <div class="login-tools">
              <el-checkbox v-model="loginForm.rememberMe">记住账号密码 30 天</el-checkbox>
              <span class="login-tip">点击验证码可刷新</span>
            </div>

            <el-form-item class="submit-item">
              <el-button
                :loading="loading"
                size="medium"
                type="primary"
                class="login-btn"
                @click.native.prevent="handleLogin"
              >
                <span v-if="!loading">登 录</span>
                <span v-else>登 录 中...</span>
              </el-button>
            </el-form-item>
          </el-form>
        </div>
      </div>
    </div>

    <div class="el-login-footer">
      <span>Copyright © 2018-2023 {{ data.appurl }} All Rights Reserved.</span>
    </div>
  </div>
</template>

<script>
import { getCodeImg } from "@/api/auth/user";
import { encrypt, decrypt } from "@/utils/jsencrypt"
import Cookies from "js-cookie";
import {
  mapState
} from 'vuex'
export default {
  name: "Login",
  computed: {
    ...mapState('website', ['data']),
    passwordLength() {
      return this.loginForm.password ? this.loginForm.password.length : 0;
    },
    isHidingPassword() {
      return this.passwordLength > 0 && !this.passwordVisible;
    }
  },
  data() {
    return {
      codeUrl: "",
      uuid: "",
      passwordVisible: false,
      mouseX: 0,
      mouseY: 0,
      isTyping: false,
      isPurpleBlinking: false,
      isBlackBlinking: false,
      isLookingAtEachOther: false,
      isPurplePeeking: false,
      typingTimer: null,
      purpleBlinkTimer: null,
      purpleBlinkResetTimer: null,
      blackBlinkTimer: null,
      blackBlinkResetTimer: null,
      purplePeekTimer: null,
      purplePeekResetTimer: null,
      loginForm: {
        account: "",
        password: "",
        rememberMe: false,
        code: "",
        uuid: ""
      },
      loginRules: {
        account: [
          { required: true, trigger: "blur", message: "请输入您的账号" }
        ],
        password: [
          { required: true, trigger: "blur", message: "请输入您的密码" }
        ],
        code: [{ required: true, trigger: "change", message: "请输入验证码" }]
      },
      loading: false,
      redirect: undefined
    };
  },
  watch: {
    $route: {
      handler: function(route) {
        this.redirect = route.query && route.query.redirect;
      },
      immediate: true
    },
    passwordVisible() {
      this.syncPurplePeek();
    },
    "loginForm.password"() {
      this.syncPurplePeek();
    }
  },
  created() {
    this.getCode();
    this.getCookie();
  },
  mounted() {
    window.addEventListener("mousemove", this.handleMouseMove);
    this.startBlinkLoop("isPurpleBlinking", "purpleBlinkTimer", "purpleBlinkResetTimer");
    this.startBlinkLoop("isBlackBlinking", "blackBlinkTimer", "blackBlinkResetTimer");
    this.syncPurplePeek();
  },
  beforeDestroy() {
    window.removeEventListener("mousemove", this.handleMouseMove);
    this.clearTimer("typingTimer");
    this.clearTimer("purpleBlinkTimer");
    this.clearTimer("purpleBlinkResetTimer");
    this.clearTimer("blackBlinkTimer");
    this.clearTimer("blackBlinkResetTimer");
    this.clearTimer("purplePeekTimer");
    this.clearTimer("purplePeekResetTimer");
  },
  methods: {
    clamp(value, min, max) {
      return Math.max(min, Math.min(max, value));
    },
    clearTimer(name) {
      if (this[name]) {
        clearTimeout(this[name]);
        this[name] = null;
      }
    },
    handleMouseMove(e) {
      this.mouseX = e.clientX;
      this.mouseY = e.clientY;
    },
    handleAccountFocus() {
      this.isTyping = true;
      this.isLookingAtEachOther = true;
      this.clearTimer("typingTimer");
      this.typingTimer = setTimeout(() => {
        this.isLookingAtEachOther = false;
        this.typingTimer = null;
      }, 800);
    },
    handleAccountBlur() {
      this.isTyping = false;
      this.isLookingAtEachOther = false;
      this.clearTimer("typingTimer");
    },
    handlePasswordFocus() {
      this.isTyping = true;
    },
    handlePasswordBlur() {
      this.isTyping = false;
    },
    togglePasswordVisibility() {
      this.passwordVisible = !this.passwordVisible;
    },
    startBlinkLoop(stateKey, timerKey, resetKey) {
      const scheduleBlink = () => {
        const delay = Math.random() * 4000 + 3000;
        this[timerKey] = setTimeout(() => {
          this[stateKey] = true;
          this[resetKey] = setTimeout(() => {
            this[stateKey] = false;
            this[resetKey] = null;
            scheduleBlink();
          }, 150);
        }, delay);
      };

      scheduleBlink();
    },
    syncPurplePeek() {
      this.clearTimer("purplePeekTimer");
      this.clearTimer("purplePeekResetTimer");

      if (this.passwordLength > 0 && this.passwordVisible) {
        const delay = Math.random() * 3000 + 2000;
        this.purplePeekTimer = setTimeout(() => {
          this.isPurplePeeking = true;
          this.purplePeekResetTimer = setTimeout(() => {
            this.isPurplePeeking = false;
            this.purplePeekResetTimer = null;
            this.syncPurplePeek();
          }, 800);
        }, delay);
      } else {
        this.isPurplePeeking = false;
      }
    },
    getCharacterPosition(refName) {
      const ref = this.$refs[refName];
      const el = Array.isArray(ref) ? ref[0] : ref;

      if (!el || !el.getBoundingClientRect) {
        return {
          faceX: 0,
          faceY: 0,
          bodySkew: 0
        };
      }

      const rect = el.getBoundingClientRect();
      const centerX = rect.left + rect.width / 2;
      const centerY = rect.top + rect.height / 3;
      const deltaX = this.mouseX - centerX;
      const deltaY = this.mouseY - centerY;

      return {
        faceX: this.clamp(deltaX / 20, -15, 15),
        faceY: this.clamp(deltaY / 30, -10, 10),
        bodySkew: this.clamp(-deltaX / 120, -6, 6)
      };
    },
    getPurpleForceLook() {
      if (this.passwordLength > 0 && this.passwordVisible) {
        return {
          x: this.isPurplePeeking ? 4 : -4,
          y: this.isPurplePeeking ? 5 : -4
        };
      }

      if (this.isLookingAtEachOther) {
        return { x: 3, y: 4 };
      }

      return null;
    },
    getBlackForceLook() {
      if (this.passwordLength > 0 && this.passwordVisible) {
        return { x: -4, y: -4 };
      }

      if (this.isLookingAtEachOther) {
        return { x: 0, y: -4 };
      }

      return null;
    },
    getFrontForceLook() {
      if (this.passwordLength > 0 && this.passwordVisible) {
        return { x: -5, y: -4 };
      }

      return null;
    },
    getPupilStyle(refName, forceLook, maxDistance) {
      let x = 0;
      let y = 0;

      if (forceLook) {
        x = forceLook.x;
        y = forceLook.y;
      } else {
        const position = this.getCharacterPosition(refName);
        x = this.clamp(position.faceX / 3, -maxDistance, maxDistance);
        y = this.clamp(position.faceY / 3, -maxDistance, maxDistance);
      }

      return {
        transform: "translate(" + x + "px, " + y + "px)"
      };
    },
    getPurpleStyle() {
      const position = this.getCharacterPosition("purpleRef");
      let transform = "skewX(" + position.bodySkew + "deg)";

      if (this.passwordLength > 0 && this.passwordVisible) {
        transform = "skewX(0deg)";
      } else if (this.isHidingPassword) {
        transform = "skewX(" + (position.bodySkew - 12) + "deg) translateX(40px)";
      } else if (this.isTyping) {
        transform = "skewX(" + (position.bodySkew - 6) + "deg) translateX(18px)";
      }

      return {
        height: (this.isTyping || this.isHidingPassword) ? "460px" : "440px",
        transform: transform
      };
    },
    getBlackStyle() {
      const position = this.getCharacterPosition("blackRef");
      let transform = "skewX(" + position.bodySkew + "deg)";

      if (this.passwordLength > 0 && this.passwordVisible) {
        transform = "skewX(0deg)";
      } else if (this.isLookingAtEachOther) {
        transform = "skewX(" + ((position.bodySkew * 1.5) + 10) + "deg) translateX(14px)";
      } else if (this.isTyping || this.isHidingPassword) {
        transform = "skewX(" + (position.bodySkew * 1.5) + "deg)";
      }

      return {
        transform: transform
      };
    },
    getOrangeStyle() {
      const position = this.getCharacterPosition("orangeRef");
      const orangeSkew = position.bodySkew * 0.9;
      return {
        transform: (this.passwordLength > 0 && this.passwordVisible)
          ? "skewX(0deg)"
          : "skewX(" + orangeSkew + "deg) translateX(8px)"
      };
    },
    getYellowStyle() {
      const position = this.getCharacterPosition("yellowRef");
      return {
        transform: (this.passwordLength > 0 && this.passwordVisible)
          ? "skewX(0deg)"
          : "skewX(" + (position.bodySkew * 0.35) + "deg) translateX(-6px)"
      };
    },
    getPurpleEyesStyle() {
      const position = this.getCharacterPosition("purpleRef");

      if (this.passwordLength > 0 && this.passwordVisible) {
        return { left: "20px", top: "35px" };
      }

      if (this.isLookingAtEachOther) {
        return { left: "55px", top: "65px" };
      }

      if (this.isHidingPassword) {
        return { left: "62px", top: "44px" };
      }

      return {
        left: (45 + position.faceX) + "px",
        top: (40 + position.faceY) + "px"
      };
    },
    getBlackEyesStyle() {
      const position = this.getCharacterPosition("blackRef");

      if (this.passwordLength > 0 && this.passwordVisible) {
        return { left: "10px", top: "24px" };
      }

      if (this.isLookingAtEachOther) {
        return { left: "24px", top: "12px" };
      }

      return {
        left: (26 + position.faceX) + "px",
        top: (32 + position.faceY) + "px"
      };
    },
    getOrangeEyesStyle() {
      const position = this.getCharacterPosition("orangeRef");

      if (this.passwordLength > 0 && this.passwordVisible) {
        return { left: "50px", top: "84px" };
      }

      return {
        left: (82 + position.faceX) + "px",
        top: (90 + position.faceY) + "px"
      };
    },
    getYellowEyesStyle() {
      const position = this.getCharacterPosition("yellowRef");

      if (this.passwordLength > 0 && this.passwordVisible) {
        return { left: "20px", top: "36px" };
      }

      return {
        left: (52 + position.faceX) + "px",
        top: (40 + position.faceY) + "px"
      };
    },
    getYellowMouthStyle() {
      const position = this.getCharacterPosition("yellowRef");

      if (this.passwordLength > 0 && this.passwordVisible) {
        return { left: "10px", top: "78px" };
      }

      return {
        left: (40 + position.faceX) + "px",
        top: (88 + position.faceY) + "px"
      };
    },
    getCode() {
      getCodeImg().then(res => {
        const { key, img } = res.data
        this.codeUrl = img;
        this.uuid = key;
      });
    },
    getCookie() {
      const account = Cookies.get("account");
      const password = Cookies.get("password");
      const rememberMe = Cookies.get('rememberMe')
      this.loginForm = {
        account: account === undefined ? this.loginForm.account : account,
        password: password === undefined ? this.loginForm.password : decrypt(password),
        rememberMe: rememberMe === undefined ? false : rememberMe === "true",
        code: "",
        uuid: this.uuid
      };
    },
    handleLogin() {
      this.$refs.loginForm.validate(valid => {
        if (valid) {
          this.loading = true;
          if (this.loginForm.rememberMe) {
            Cookies.set("account", this.loginForm.account, { expires: 30 });
            Cookies.set("password", encrypt(this.loginForm.password), { expires: 30 });
            Cookies.set('rememberMe', this.loginForm.rememberMe, { expires: 30 });
          } else {
            Cookies.remove("account");
            Cookies.remove("password");
            Cookies.remove('rememberMe');
          }
          this.loginForm.uuid = this.uuid
          this.$store.dispatch("user/login", this.loginForm).then(() => {
            // this.$router.push({ path: this.redirect || "/" }).catch(()=>{});
            this.$router.push({ path: this.redirect || "/" });
            this.loading = false;
          }).catch((res) => {
            this.loading = false;
            this.loginForm.code = "";
            this.getCode();
          });
        }
      });
    }
  }
};
</script>

<style rel="stylesheet/scss" lang="scss">
.login-page {
  position: relative;
  min-height: 100vh;
  overflow-x: hidden;
  background: linear-gradient(90deg, #8f98a8 0%, #818999 38%, #ffffff 38%, #ffffff 100%);
}

.login-layout {
  min-height: 100vh;
  display: flex;
  align-items: stretch;
  justify-content: space-between;
}

.login-banner {
  position: relative;
  flex: 1;
  overflow: hidden;
  color: #fff;
  background:
    radial-gradient(circle at 24% 20%, rgba(255, 255, 255, 0.14), transparent 24%),
    radial-gradient(circle at 76% 30%, rgba(255, 255, 255, 0.08), transparent 22%),
    radial-gradient(circle at 55% 72%, rgba(61, 76, 102, 0.14), transparent 28%),
    linear-gradient(180deg, #8e96a5 0%, #7f8797 100%);
}

.banner-mask {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(180deg, rgba(255, 255, 255, 0.08), rgba(39, 49, 66, 0.08));
}

.banner-glow {
  position: absolute;
  border-radius: 50%;
  filter: blur(30px);
  opacity: 0.12;
  animation: glowPulse 8s ease-in-out infinite;
}

.glow-one {
  top: 14%;
  left: 10%;
  width: 200px;
  height: 200px;
  background: rgba(255, 255, 255, 0.12);
}

.glow-two {
  right: 10%;
  bottom: 14%;
  width: 220px;
  height: 220px;
  background: rgba(99, 118, 150, 0.1);
  animation-delay: -3s;
}

.banner-particles {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.particle {
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.26);
  box-shadow: 0 0 10px rgba(255, 255, 255, 0.08);
}

.particle-1 {
  top: 18%;
  left: 18%;
  width: 8px;
  height: 8px;
  animation: floatParticle 7s ease-in-out infinite;
}

.particle-2 {
  top: 28%;
  right: 20%;
  width: 12px;
  height: 12px;
  animation: floatParticle 9s ease-in-out infinite -2s;
}

.particle-3 {
  left: 12%;
  bottom: 24%;
  width: 10px;
  height: 10px;
  animation: floatParticle 8s ease-in-out infinite -1s;
}

.particle-4 {
  top: 52%;
  right: 12%;
  width: 6px;
  height: 6px;
  animation: floatParticle 6s ease-in-out infinite -3s;
}

.particle-5 {
  top: 38%;
  left: 46%;
  width: 14px;
  height: 14px;
  animation: floatParticle 10s ease-in-out infinite -4s;
}

.banner-content {
  position: relative;
  z-index: 1;
  height: 100%;
  padding: 42px 48px 48px;
  display: flex;
  flex-direction: column;
}

.brand-wrap {
  display: flex;
  align-items: center;
  gap: 16px;
}

.brand-mark {
  width: 52px;
  height: 52px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.18);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
}

.brand-name {
  font-size: 26px;
  font-weight: 700;
}

.brand-desc {
  margin-top: 4px;
  font-size: 14px;
  opacity: 0.82;
}

.banner-visual {
  position: relative;
  flex: 1;
  min-height: 0;
  margin: 12px 0 18px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.visual-stage-scale {
  transform: scale(1.08);
  transform-origin: center center;
}

.visual-stage {
  position: relative;
  width: 560px;
  height: 440px;
}

.character {
  position: absolute;
  bottom: 0;
  box-shadow: 0 16px 28px rgba(33, 41, 70, 0.08);
  transition: transform 0.7s ease, height 0.7s ease;
}

.character-purple {
  left: 78px;
  width: 176px;
  height: 440px;
  border-radius: 10px 10px 0 0;
  background: #6c3ff5;
  transform-origin: bottom center;
  z-index: 1;
}

.character-black {
  left: 246px;
  width: 120px;
  height: 342px;
  border-radius: 6px 6px 0 0;
  background: #252525;
  z-index: 2;
}

.character-orange {
  left: 0;
  width: 250px;
  height: 218px;
  border-radius: 126px 126px 0 0;
  background: #ff9b6b;
  z-index: 3;
}

.character-yellow {
  left: 306px;
  width: 140px;
  height: 252px;
  border-radius: 70px 70px 0 0;
  background: #e8d754;
  z-index: 4;
}

.eyes-wrap {
  position: absolute;
  display: flex;
  align-items: center;
  transition: left 0.2s ease-out, top 0.2s ease-out;
}

.eyes-wrap-purple {
  gap: 32px;
}

.eyes-wrap-black {
  gap: 24px;
}

.eyes-wrap-orange {
  gap: 32px;
}

.eyes-wrap-yellow {
  gap: 24px;
}

.eye-ball {
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  transition: height 0.15s ease, border-radius 0.15s ease;
}

.eye-ball-sm {
  width: 16px;
  height: 16px;
}

.eye-ball.blinking,
.eye-ball-sm.blinking {
  height: 2px;
  border-radius: 999px;
}

.pupil {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #2d2d2d;
  transition: transform 0.1s ease-out;
}

.pupil-sm {
  width: 6px;
  height: 6px;
}

.bare-pupil {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #2d2d2d;
  transition: transform 0.1s ease-out;
}

.character-yellow .mouth {
  position: absolute;
  width: 80px;
  height: 4px;
  border-radius: 999px;
  background: #3f3f3f;
  transition: left 0.2s ease-out, top 0.2s ease-out;
}

.banner-footer {
  display: flex;
  align-items: center;
  gap: 28px;
  justify-content: flex-start;
}

.banner-link {
  font-size: 13px;
  color: rgba(255, 255, 255, 0.68);
  text-decoration: none;
  transition: color 0.2s ease;
}

.banner-link:hover {
  color: rgba(255, 255, 255, 0.96);
}

.login-panel {
  width: 520px;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 48px;
  background: #ffffff;
}

.login-card {
  width: 100%;
  max-width: 420px;
  padding: 0;
  border-radius: 0;
  background: transparent;
  border: 0;
  box-shadow: none;
}

.login-header {
  margin-bottom: 34px;
  text-align: center;
}

.login-header h3 {
  margin: 0;
  font-size: 44px;
  font-weight: 700;
  color: #111827;
  letter-spacing: -0.03em;
}

.login-header p {
  margin: 8px 0 0;
  font-size: 13px;
  color: #9ca3af;
}

.login-form {
  .el-form-item {
    margin-bottom: 18px;
  }

  .el-input__inner {
    height: 48px;
    line-height: 48px;
    padding-left: 18px;
    padding-right: 48px;
    border-color: #edf0f4;
    background: #ffffff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .el-input__inner:focus {
    border-color: #d9dfe8;
    box-shadow: 0 0 0 2px rgba(17, 24, 39, 0.03);
  }

  .input-icon {
    display: none;
  }
}

.field-label {
  margin-bottom: 10px;
  padding-left: 4px;
  font-size: 13px;
  font-weight: 500;
  color: #111827;
}

.password-toggle {
  width: 28px;
  height: 28px;
  margin: 10px 14px 0 0;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: transparent;
  border: 0;
  color: #9ca3af;
  cursor: pointer;
  transition: all 0.2s ease;
}

.password-toggle:hover {
  color: #6b7280;
}

.password-toggle-icon {
  width: 16px;
  height: 16px;
}

.code-form-item {
  margin-bottom: 16px;
}

.code-row {
  display: flex;
  align-items: center;
  gap: 12px;
}

.login-code {
  width: 156px;
  height: 48px;
  overflow: hidden;
  border-radius: 5px;
  border: 1px solid #edf0f4;
  background: #ffffff;
  cursor: pointer;
  flex-shrink: 0;
}

.login-code-img {
  width: 100%;
  height: 100%;
  display: block;
}

.login-tools {
  margin-bottom: 22px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  color: #9ca3af;
  font-size: 13px;
}

.login-tip {
  line-height: 1;
  color: #8b95a4;
}

.submit-item {
  margin-bottom: 0 !important;
}

.login-btn {
  width: 100%;
  height: 48px;
  font-size: 16px;
  font-weight: 600;
  box-shadow: none;
}

.el-login-footer {
  position: fixed;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 3;
  height: 40px;
  line-height: 40px;
  text-align: center;
  color: rgba(255, 255, 255, 0.92);
  font-family: Arial;
  font-size: 12px;
  letter-spacing: 1px;
}

@keyframes glowPulse {
  0%, 100% {
    transform: scale(1) translateY(0);
    opacity: 0.36;
  }
  50% {
    transform: scale(1.1) translateY(-12px);
    opacity: 0.62;
  }
}

@keyframes floatParticle {
  0%, 100% {
    transform: translate3d(0, 0, 0);
    opacity: 0.35;
  }
  50% {
    transform: translate3d(0, -18px, 0);
    opacity: 0.9;
  }
}

@keyframes stageFloat {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-8px);
  }
}

@keyframes purpleLift {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-6px);
  }
}

@keyframes blackFloat {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-5px);
  }
}

@keyframes blobBounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-7px);
  }
}

@media (max-width: 1200px) {
  .login-panel {
    width: 460px;
    padding: 28px;
  }

  .banner-content {
    padding: 36px 36px 42px;
  }

  .banner-visual {
    margin: 0 0 16px;
  }

  .visual-stage-scale {
    transform: scale(0.88);
  }
}

@media (max-width: 900px) {
  .login-page {
    height: 100vh;
    overflow: hidden;
    background: #ffffff;
  }

  .login-layout {
    display: block;
    height: 100vh;
    overflow-x: hidden;
  }

  .login-banner {
    display: none;
  }

  .login-panel {
    width: 100%;
    min-height: auto;
    height: 100vh;
    padding: 20px;
    padding-bottom: 72px;
    background: #ffffff;
    overflow: hidden;
    box-sizing: border-box;
  }

  .login-card {
    max-width: 420px;
    margin: 0 auto;
    padding: 36px 24px 28px;
  }

  .login-header {
    margin-bottom: 28px;
  }

  .el-login-footer {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 10;
    height: 40px;
    line-height: 40px;
    padding: 0 16px;
    color: #9ca3af;
    background: #ffffff;
  }
}

@media (max-width: 480px) {
  .login-panel {
    padding: 16px;
  }

  .login-card {
    max-width: 100%;
  }

  .login-header h3 {
    font-size: 26px;
  }

  .code-row {
    gap: 8px;
    flex-direction: row;
    align-items: center;
  }

  .code-row .el-input {
    flex: 1;
    min-width: 0;
  }

  .login-code {
    width: 112px;
    min-width: 112px;
    max-width: 112px;
  }

  .login-tools {
    align-items: flex-start;
    flex-direction: column;
    gap: 10px;
  }
}
</style>
