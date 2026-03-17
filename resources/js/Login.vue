<template>
  <div class="login-container" :class="{ 'dark-mode': isDarkMode }">
    
    <transition name="slide-fade">
      <div v-if="showLogoutToast" class="toast-notification-logout">
        <div class="toast-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/>
          </svg>
        </div>
        <div class="toast-content">
          <strong class="toast-title">Terima kasih telah menggunakan Marketing SuperApps</strong>
          <span class="toast-subtitle">Semoga Harimu Menyenangkan!</span>
        </div>
      </div>
    </transition>

    <div class="login-left" :style="gradientStyle">
      <div class="branding">
        <div class="logo-box">
          <img :src="logoGambar" alt="Logo GO" class="logo-go-login" />
        </div>
        <h1>Marketing SuperApps</h1>
        <p>Kelola Pekerjaanmu Dengan Ganesha Operation Expert</p>
      </div>
    </div>

    <div class="login-right">
      <button class="theme-toggle" @click="toggleDarkMode($event)" :title="isDarkMode ? 'Beralih ke Light Mode' : 'Beralih ke Dark Mode'">
        <svg v-if="isDarkMode" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
        <svg v-else width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
      </button>

      <div class="form-wrapper">
        <div class="form-header">
          <h2><b>Welcome!</b></h2>
          <p class="subtitle">Enter your NIK and Password to login</p>
        </div>

        <form @submit.prevent="handleLogin">
          <div class="input-group">
            <label>NIK</label>
            <input type="text" v-model="form.nik" placeholder="Enter NIK" required />
          </div>

          <div class="input-group">
            <label>Password</label>
            <input type="password" v-model="form.password" placeholder="Enter Password" required />
          </div>

          <p v-if="errorMessage" class="error-msg">{{ errorMessage }}</p>

          <button type="submit" class="btn-login" :class="{'btn-success': isSuccess}" :disabled="isLoading || isSuccess">
            <span v-if="isLoading">Loading...</span>
            <span v-else-if="isSuccess">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="margin-right:5px; vertical-align: middle;"><polyline points="20 6 9 17 4 12"></polyline></svg>
              Berhasil!
            </span>
            <span v-else>SIGN IN</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import logoGambar from './logo-go.png';

const router = useRouter();
const form = ref({ nik: '', password: '' });
const errorMessage = ref('');
const isLoading = ref(false);
const isSuccess = ref(false);
const showLogoutToast = ref(false); 

const isDarkMode = ref(localStorage.getItem('theme') === 'dark');

const toggleDarkMode = (event) => {
  const isDark = !isDarkMode.value;
  localStorage.setItem('theme', isDark ? 'dark' : 'light');

  document.documentElement.style.backgroundColor = isDark ? '#121212' : '#f8f9fa';

  if (!document.startViewTransition) {
    isDarkMode.value = isDark;
    return;
  }

  const x = event.clientX;
  const y = event.clientY;
  const endRadius = Math.hypot(
    Math.max(x, window.innerWidth - x),
    Math.max(y, window.innerHeight - y)
  );

  document.documentElement.classList.add('disable-transitions');

  const transition = document.startViewTransition(() => {
    isDarkMode.value = isDark;
  });

  transition.ready.then(() => {
    const clipPath = [
      `circle(0px at ${x}px ${y}px)`,
      `circle(${endRadius}px at ${x}px ${y}px)`
    ];

    document.documentElement.animate(
      { clipPath: clipPath },
      { duration: 600, easing: 'ease-in-out', pseudoElement: '::view-transition-new(root)' }
    );
  });

  transition.finished.then(() => {
    document.documentElement.classList.remove('disable-transitions');
  });
};

const animationDuration = 30; 
const gradientStyle = ref({});

onMounted(() => {
  document.title = "Login | Marketing SuperApps";

  if (localStorage.getItem('theme') === 'dark') {
    document.documentElement.style.backgroundColor = '#121212';
  } else {
    document.documentElement.style.backgroundColor = '#f8f9fa';
  }

  const now = Date.now() / 1000;
  const timeOffset = now % animationDuration;
  gradientStyle.value = {
    animationDelay: `-${timeOffset}s`,
    animationDuration: `${animationDuration}s` 
  };

  if (sessionStorage.getItem('showLogoutToast') === 'true') {
    showLogoutToast.value = true;
    sessionStorage.removeItem('showLogoutToast'); 
    setTimeout(() => { showLogoutToast.value = false; }, 5000);
  }
});

const handleLogin = async () => {
  isLoading.value = true;
  errorMessage.value = '';

  try {
    const response = await fetch('/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify(form.value)
    });

    if (response.ok) {
      isSuccess.value = true;
      sessionStorage.setItem('showWelcomeToast', 'true');
      
      setTimeout(() => {
        if (document.startViewTransition) {
          document.startViewTransition(async () => {
            await router.push('/'); 
          });
        } else {
          router.push('/');
        }
      }, 800);

    } else {
      const errorData = await response.json();
      errorMessage.value = errorData.message || 'NIK atau Password salah.';
      isLoading.value = false;
    }
  } catch (error) {
    errorMessage.value = 'Terjadi kesalahan sistem koneksi.';
    isLoading.value = false;
  }
};
</script>

<style scoped>
.login-container * { -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;}
.login-container input { -webkit-user-select: auto; -moz-user-select: auto; -ms-user-select: auto; user-select: auto; }

.login-container { display: flex; height: 100vh; font-family: 'Segoe UI', sans-serif; transition: background-color 0.3s ease; }
.login-left { flex: 1; display: flex; justify-content: center; align-items: center; color: white; text-align: center; background: linear-gradient(-45deg, #E30613, #E55A28, #F9B233, #E30613); background-size: 400% 400%; animation: gerakGradasi ease infinite; }
.branding { display: flex; flex-direction: column; align-items: center; }
.logo-box { background: white; padding: 15px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px; }
.logo-go-login { width: 60px; height: 60px; object-fit: contain; }
.branding h1 { margin: 0; font-size: 28px; font-weight: bold; }
.branding p { margin-top: 10px; font-size: 14px; opacity: 0.9; }

.login-right { flex: 1; background: #fafafa; display: flex; justify-content: center; align-items: center; position: relative; transition: background-color 0.3s ease; }
.theme-toggle { position: absolute; top: 25px; right: 25px; background: none; border: none; cursor: pointer; color: #718096; padding: 8px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; }
.theme-toggle:hover { background-color: rgba(0,0,0,0.05); color: #1a202c; }

.form-wrapper { width: 100%; max-width: 350px; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: background-color 0.3s ease, box-shadow 0.3s ease; }
.form-header h2 { margin: 0 0 5px 0; font-size: 24px; color: #1a202c; transition: color 0.3s ease;}
.form-header .subtitle { color: #718096; font-size: 12px; margin-bottom: 30px; transition: color 0.3s ease;}

.input-group { margin-bottom: 20px; display: flex; flex-direction: column; }
.input-group label { font-size: 12px; color: #4a5568; margin-bottom: 5px; font-weight: 500; transition: color 0.3s ease;}
.input-group input { padding: 12px; border: 1px solid #e2e8f0; border-radius: 6px; background: #f8fafc; font-size: 14px; outline: none; transition: all 0.3s ease; color: #333;}
.input-group input:focus { border-color: #E30613; }

.input-group input:-webkit-autofill,
.input-group input:-webkit-autofill:hover,
.input-group input:-webkit-autofill:focus,
.input-group input:-webkit-autofill:active {
  -webkit-box-shadow: 0 0 0 30px #f8fafc inset !important;
  -webkit-text-fill-color: #333 !important;
  transition: background-color 5000s ease-in-out 0s;
}

.btn-login { width: 100%; background: #ff6b6b; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1); margin-top: 10px; display: flex; justify-content: center; align-items: center;}
.btn-login:hover:not(:disabled) { background: #ff5252; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(227, 6, 19, 0.2);}
.btn-login:disabled { opacity: 0.7; cursor: not-allowed; }
.btn-success { background-color: #28a745 !important; box-shadow: 0 0 20px rgba(40, 167, 69, 0.4) !important; transform: scale(1.02); opacity: 1 !important;}

.error-msg { color: red; font-size: 12px; margin-top: -10px; margin-bottom: 10px; }

.slide-fade-enter-active, .slide-fade-leave-active { transition: all 0.5s cubic-bezier(0.2, 0.8, 0.2, 1); }
.slide-fade-enter-from, .slide-fade-leave-to { transform: translate(-50%, -20px); opacity: 0; }
.toast-notification-logout { position: fixed; top: 25px; left: 50%; transform: translateX(-50%); background-color: #17a2b8; color: white; padding: 12px 25px; border-radius: 8px; display: flex; align-items: center; gap: 15px; z-index: 9999; box-shadow: 0 10px 25px rgba(23, 162, 184, 0.3); }
.toast-icon { width: 32px; height: 32px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; justify-content: center; align-items: center; padding: 5px; }
.toast-icon svg { width: 100%; height: 100%; opacity: 0; animation: checkPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; animation-delay: 0.5s; }
@keyframes checkPop { 0% { transform: scale(0); opacity: 0; } 50% { transform: scale(1.3); opacity: 1; } 100% { transform: scale(1); opacity: 1; } }
.toast-content { display: flex; flex-direction: column; font-size: 14px; }
.toast-title { font-size: 15px; margin-bottom: 2px; display: block; font-weight: bold;}
.toast-subtitle { display: block; font-size: 13px; opacity: 0.9;}

/* DARK MODE LOGIN */
.dark-mode .login-right { background-color: #121212 !important; }
.dark-mode .form-wrapper { background-color: #1e1e1e !important; box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important; }
.dark-mode .form-header h2 { color: #e0e0e0 !important; }
.dark-mode .form-header .subtitle { color: #aaa !important; }
.dark-mode .input-group label { color: #bbb !important; }
.dark-mode .input-group input { background-color: #2c2c2c !important; border-color: #444 !important; color: #e0e0e0 !important; }
.dark-mode .input-group input:focus { border-color: #E30613 !important; }
.dark-mode .theme-toggle { color: #aaa !important; }
.dark-mode .theme-toggle:hover { background-color: rgba(255,255,255,0.1) !important; color: #fff !important; }

.dark-mode .input-group input:-webkit-autofill,
.dark-mode .input-group input:-webkit-autofill:hover,
.dark-mode .input-group input:-webkit-autofill:focus,
.dark-mode .input-group input:-webkit-autofill:active {
  -webkit-box-shadow: 0 0 0 30px #2c2c2c inset !important;
  -webkit-text-fill-color: #e0e0e0 !important;
  transition: background-color 5000s ease-in-out 0s;
}

@media (max-width: 768px) {
  .login-container { flex-direction: column; }
  .login-left { flex: none; padding: 30px 20px; border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; }
  .branding h1 { font-size: 22px; }
  .login-right { flex: 1; align-items: flex-start; padding: 20px; }
  .form-wrapper { padding: 30px 20px; box-shadow: none; background: transparent !important; }
  .theme-toggle { top: 15px; right: 15px; }
  .dark-mode .form-wrapper { background: transparent !important; box-shadow: none !important;}
}
@keyframes gerakGradasi { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
</style>

<style>
.disable-transitions, .disable-transitions * { transition: none !important; }
::view-transition-old(root), ::view-transition-new(root) { animation: none; mix-blend-mode: normal; }
</style>