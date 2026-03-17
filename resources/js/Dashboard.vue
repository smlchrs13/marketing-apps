<template>
  <transition name="fade-screen" mode="out-in">
    
    <div class="layout" :class="{ 'dark-mode': isDarkMode }" v-if="user" key="app-ready">
      
      <transition name="slide-fade">
        <div v-if="showToast" class="toast-notification">
          <div class="toast-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
          </div>
          <div class="toast-content">
            <strong class="toast-title">Welcome To Marketing SuperApps</strong>
            <span class="toast-subtitle">Enjoy Your Day, {{ firstName }}!</span>
          </div>
        </div>
      </transition>

      <div class="sidebar-overlay" v-if="isMobileMenuOpen" @click="toggleMobileMenu"></div>

      <aside class="sidebar" :class="{ 'sidebar-open': isMobileMenuOpen, 'sidebar-hidden': isSidebarHidden }">
        <div class="logo-container">
          <div class="logo-wrapper" @click="changeMenu('home')" style="cursor: pointer;">
            <img :src="logoGambar" alt="Logo GO" class="logo-img" />
            <span class="logo-text">Ganesha Operation</span>
          </div>
          
          <div class="sidebar-icons">
            <button class="icon-btn" title="Collapse All Module" @click="collapseAllModules">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2" /><line x1="8" y1="12" x2="16" y2="12" /></svg>
            </button>
            <button class="icon-btn" title="Sembunyikan Sidebar" @click="toggleSidebarDesktop">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="11 17 6 12 11 7" /><polyline points="18 17 13 12 18 7" /></svg>
            </button>
          </div>
        </div>
        
        <nav class="menu">
          <div class="menu-item-dropdown" @click="toggleSelma">
            <span>SELMA</span>
            <span class="arrow" :class="{ 'arrow-down': isSelmaOpen }">▶</span>
          </div>
          
          <transition name="submenu-slide">
            <div class="submenu-list" v-show="isSelmaOpen">
              <div class="submenu-item" @click="showComingSoon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg> 
                Riset Produk
              </div>
              <div class="submenu-item" @click="showComingSoon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="8" y1="6" x2="16" y2="6"></line><line x1="16" y1="14" x2="16" y2="18"></line><line x1="8" y1="10" x2="8.01" y2="10"></line><line x1="12" y1="10" x2="12.01" y2="10"></line><line x1="16" y1="10" x2="16.01" y2="10"></line><line x1="8" y1="14" x2="8.01" y2="14"></line><line x1="12" y1="14" x2="12.01" y2="14"></line><line x1="8" y1="18" x2="8.01" y2="18"></line><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                Kalkulator Produk
              </div>
              <div class="submenu-item" @click="showComingSoon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                Verifikasi Ajuan Produk
              </div>
              <div class="submenu-item" @click="showComingSoon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                PO Produk
              </div>
            </div>
          </transition>

          <hr class="menu-divider" />

          <div class="menu-item-dropdown" @click="togglePengajuan">
            <span>PENGAJUAN PESANAN PRODUK</span>
            <span class="arrow" :class="{ 'arrow-down': isPengajuanOpen }">▶</span>
          </div>
          <transition name="submenu-slide">
            <div class="submenu-list" v-show="isPengajuanOpen">
              <div class="submenu-item" :class="{'active-submenu': activeMenu === 'pesanan'}" @click="changeMenu('pesanan')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" /><polyline points="3.27 6.96 12 12.01 20.73 6.96" /><line x1="12" y1="22.08" x2="12" y2="12" /></svg> 
                Pusat
              </div>
            </div>
          </transition>
        </nav>
      </aside>

      <main class="main-content">
        <header class="topbar">
          <div class="topbar-left">
            <button class="mobile-menu-btn" :class="{'desktop-show': isSidebarHidden}" @click="toggleMobileMenuDesktop">☰</button>
            
            <div class="topbar-icons">
              <button @click="toggleDarkMode($event)" :title="isDarkMode ? 'Beralih ke Light Mode' : 'Beralih ke Dark Mode'" class="icon-btn-top">
                <svg v-if="isDarkMode" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
              </button>
              
              <div class="notification-wrapper" ref="notificationWrapperRef">
                <button title="Notifikasi" class="icon-btn-top" @click="toggleNotifications">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                  <span class="notif-badge" v-if="unreadNotifCount > 0">{{ unreadNotifCount }}</span>
                </button>

                <transition name="slide-fade-down">
                  <div v-if="showNotifications" class="notification-dropdown">
                    <div class="notif-header">
                      <h4>Notifikasi</h4>
                      <input type="date" v-model="filterNotifDate" class="notif-date-picker" title="Filter berdasarkan tanggal" />
                    </div>
                    <div class="notif-body">
                      <div v-if="filteredNotif.length === 0" class="notif-empty">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:10px; opacity:0.5;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        <p>Tidak ada notifikasi di tanggal ini.</p>
                      </div>
                      <div v-else v-for="notif in filteredNotif" :key="notif.id" class="notif-item" :class="{ 'unread': !notif.isRead }" @click="markAsRead(notif.id)">
                        <div class="notif-icon">
                          <svg v-if="notif.type === 'success'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                          <svg v-else-if="notif.type === 'warning'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d39e00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                          <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2196F3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        </div>
                        <div class="notif-content">
                          <strong>{{ notif.title }}</strong>
                          <p>{{ notif.message }}</p>
                          <span class="notif-time">{{ formatTime(notif.date) }}</span>
                        </div>
                      </div>
                    </div>
                    <div class="notif-footer" v-if="unreadNotifCount > 0" @click="markAllAsRead">
                      Tandai semua sudah dibaca
                    </div>
                  </div>
                </transition>
              </div>
            </div>
          </div>
          
          <div class="user-profile-wrapper" ref="profileWrapperRef">
            <div class="user-info-trigger" @click="toggleDropdown">
              <div class="user-text">
                <span class="profile-nik">{{ user.nik }} <span class="fw-normal">({{ user.nama_cabang }})</span></span><br />
                <span class="karyawan-name">{{ user.name }}</span>
              </div>
              <img :src="logoGambar" class="user-avatar" alt="User" />
            </div>
            
            <transition name="slide-fade-down">
              <div v-if="showDropdown" class="advanced-dropdown">
                <div class="dropdown-header">
                  <img :src="logoGambar" class="dropdown-avatar-large" alt="User" />
                  <div class="dropdown-header-text">
                    <strong class="dropdown-user-nik">{{ user.nik }}</strong>
                    <span class="dropdown-user-name">{{ user.name }}</span>
                  </div>
                </div>
                <div class="dropdown-divider"></div>
                <button class="dropdown-action-btn" @click="openChangePassword">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
                  Change Password
                </button>
                <div class="dropdown-divider"></div>
                <button class="dropdown-action-btn logout-btn" @click="handleLogout">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E30613" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><polyline points="16 17 21 12 16 7" /><line x1="21" y1="12" x2="9" y2="12" /></svg>
                  Keluar
                </button>
              </div>
            </transition>
          </div>
        </header>

        <div class="content-body">
          
          <transition name="page-fade" mode="out-in">
            
            <div v-if="activeMenu === 'home'" key="home" class="dashboard-home">
              <h2 class="page-title-home">Dashboard Menu Utama</h2>
              <div class="dashboard-grid">
                <div class="menu-card" @click="changeMenu('pesanan')">
                  <div class="card-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" /><polyline points="3.27 6.96 12 12.01 20.73 6.96" /><line x1="12" y1="22.08" x2="12" y2="12" /></svg>
                  </div>
                  <h3>Pengajuan Pesanan Produk</h3>
                  <p>Kelola data, ajukan pesanan, dan export dokumen produk cabang Pusat.</p>
                </div>
                
                <div class="menu-card" @click="changeMenu('selma_menu')">
                  <div class="card-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                  </div>
                  <h3>SELMA</h3>
                  <p>Sistem E-Learning dan Management Aplikasi terpadu.</p>
                </div>
              </div>
            </div>

            <div v-else-if="activeMenu === 'selma_menu'" key="selma" class="dashboard-home">
              <div class="header-action-row" style="margin-bottom: 0;">
                <h2 class="page-title-home">Modul SELMA</h2>
                <button class="btn-outline" @click="changeMenu('home')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:5px;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                  Kembali
                </button>
              </div>
              <p style="color: #666; font-size: 14px; margin-top: 5px; margin-bottom: 20px;">Silakan pilih sub-modul yang ingin Anda akses.</p>
              
              <div class="dashboard-grid">
                <div class="menu-card" @click="showComingSoon">
                  <div class="card-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                  </div>
                  <h3>Riset Produk</h3>
                  <p>Segera Hadir</p>
                </div>
                <div class="menu-card" @click="showComingSoon">
                  <div class="card-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="8" y1="6" x2="16" y2="6"></line><line x1="16" y1="14" x2="16" y2="18"></line><line x1="8" y1="10" x2="8.01" y2="10"></line><line x1="12" y1="10" x2="12.01" y2="10"></line><line x1="16" y1="10" x2="16.01" y2="10"></line><line x1="8" y1="14" x2="8.01" y2="14"></line><line x1="12" y1="14" x2="12.01" y2="14"></line><line x1="8" y1="18" x2="8.01" y2="18"></line><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                  </div>
                  <h3>Kalkulator Produk</h3>
                  <p>Segera Hadir</p>
                </div>
                <div class="menu-card" @click="showComingSoon">
                  <div class="card-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                  </div>
                  <h3>Verifikasi Ajuan Produk</h3>
                  <p>Segera Hadir</p>
                </div>
                <div class="menu-card" @click="showComingSoon">
                  <div class="card-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                  </div>
                  <h3>PO Produk</h3>
                  <p>Segera Hadir</p>
                </div>
              </div>
            </div>

            <PesananProduk v-else-if="activeMenu === 'pesanan'" key="pesanan" :is-dark-mode="isDarkMode" />

            <div v-else-if="activeMenu === 'change_password'" key="password" class="change-password-container">
              <h3 class="page-title">Change Password</h3>
              <form @submit.prevent="submitPasswordChange" class="password-form">
                <div class="form-group">
                  <label>Password Lama</label>
                  <div class="input-with-icon">
                    <input :type="showPass.old ? 'text' : 'password'" v-model="passForm.old_password" required />
                    <span class="eye-icon" @click="showPass.old = !showPass.old">
                      <svg v-if="showPass.old" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                      <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </span>
                  </div>
                </div>
                <div class="form-group">
                  <label>Password Baru</label>
                  <div class="input-with-icon">
                    <input :type="showPass.new ? 'text' : 'password'" v-model="passForm.new_password" required />
                    <span class="eye-icon" @click="showPass.new = !showPass.new">
                      <svg v-if="showPass.new" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                      <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </span>
                  </div>
                </div>
                <div class="form-group">
                  <label>Konfirmasi Password</label>
                  <div class="input-with-icon">
                    <input :type="showPass.confirm ? 'text' : 'password'" v-model="passForm.confirm_password" required />
                    <span class="eye-icon" @click="showPass.confirm = !showPass.confirm">
                      <svg v-if="showPass.confirm" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                      <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </span>
                  </div>
                </div>
                <p v-if="passMessage" :class="isPassError ? 'text-danger' : 'text-success'" style="font-size: 13px;">{{ passMessage }}</p>
                <div class="form-actions">
                  <button type="submit" class="btn-green btn-simpan" :disabled="isSubmitting">
                    {{ isSubmitting ? 'Menyimpan...' : 'SIMPAN' }}
                  </button>
                </div>
              </form>
            </div>
          
          </transition>

          <footer class="main-footer">
            © 2026 Marketing - Ganesha Operation. All rights reserved.
          </footer>
        </div>
      </main>
    </div>
    
    <div v-else key="app-loading" class="loading-container" :class="{ 'dark-mode': isDarkMode }">
      <div class="loading-text">Ganesha&nbsp;<span class="loader-o"></span>peration</div>
    </div>

  </transition>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import logoGambar from './logo-go.png';
import PesananProduk from './PesananProduk.vue';

const router = useRouter();
const user = ref(null);
const showDropdown = ref(false);
const showToast = ref(false);
const firstName = ref('');

const profileWrapperRef = ref(null);
const notificationWrapperRef = ref(null);

const isMobileMenuOpen = ref(false);
const isSidebarHidden = ref(false); 
const isDarkMode = ref(localStorage.getItem('theme') === 'dark');

const isSelmaOpen = ref(false);
const isPengajuanOpen = ref(false);
const activeMenu = ref('home');

const passForm = ref({ old_password: '', new_password: '', confirm_password: '' });
const showPass = ref({ old: false, new: false, confirm: false }); 
const passMessage = ref('');
const isPassError = ref(false);
const isSubmitting = ref(false);

const showNotifications = ref(false);
const filterNotifDate = ref('');

// === LOGIKA TAB TITLE FLASHING ===
let titleInterval = null;
const originalTitle = ref("Dashboard | Marketing SuperApps");

const notifications = ref([
  { id: 1, title: 'Pesanan Disetujui', message: 'Pesanan nomor 011/GO-SSVKS/XI/2026 telah disetujui Pusat.', date: new Date().toISOString().split('T')[0], type: 'success', isRead: false },
  { id: 2, title: 'Revisi Diperlukan', message: 'Mohon lengkapi dokumen pesanan 001/GO-SSVKS/XI/2026.', date: new Date().toISOString().split('T')[0], type: 'warning', isRead: false },
  { id: 3, title: 'Pembaruan Sistem', message: 'Modul SELMA akan segera hadir.', date: '2026-03-01', type: 'info', isRead: true },
]);

const unreadNotifCount = computed(() => notifications.value.filter(n => !n.isRead).length);

// PERBAIKAN: Fungsi Watcher untuk animasi Judul Browser (Flash Title)
watch(unreadNotifCount, (newCount) => {
  clearInterval(titleInterval);
  
  if (newCount > 0) {
    let showOriginal = false;
    titleInterval = setInterval(() => {
      document.title = showOriginal 
        ? originalTitle.value 
        : `(${newCount}) Notifikasi Diterima`;
      showOriginal = !showOriginal;
    }, 1000); // Berganti setiap 1 detik
  } else {
    document.title = originalTitle.value;
  }
}, { immediate: true });

const filteredNotif = computed(() => {
  if (!filterNotifDate.value) return notifications.value;
  return notifications.value.filter(n => n.date === filterNotifDate.value);
});

const toggleNotifications = () => {
  showNotifications.value = !showNotifications.value;
  if (showNotifications.value) showDropdown.value = false; 
};

const markAsRead = (id) => {
  const notif = notifications.value.find(n => n.id === id);
  if (notif) notif.isRead = true;
};

const markAllAsRead = () => {
  notifications.value.forEach(n => n.isRead = true);
};

const formatTime = (dateString) => {
  const options = { day: 'numeric', month: 'short', year: 'numeric' };
  return new Date(dateString).toLocaleDateString('id-ID', options);
};

let idleTimer = null;
const IDLE_TIMEOUT = 15 * 60 * 1000; 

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

const handleClickOutside = (event) => {
  if (profileWrapperRef.value && !profileWrapperRef.value.contains(event.target)) {
    showDropdown.value = false;
  }
  if (notificationWrapperRef.value && !notificationWrapperRef.value.contains(event.target)) {
    showNotifications.value = false;
  }
};

const showComingSoon = () => { alert("Fitur ini akan segera dibuat pada tahap selanjutnya!"); };

const toggleDropdown = () => { 
  showDropdown.value = !showDropdown.value; 
  if (showDropdown.value) showNotifications.value = false; 
};
const toggleMobileMenu = () => { isMobileMenuOpen.value = !isMobileMenuOpen.value; };
const toggleMobileMenuDesktop = () => {
  if (window.innerWidth <= 768) { isMobileMenuOpen.value = !isMobileMenuOpen.value; } 
  else { isSidebarHidden.value = !isSidebarHidden.value; }
};
const collapseAllModules = () => { isSelmaOpen.value = false; isPengajuanOpen.value = false; };
const toggleSidebarDesktop = () => { isSidebarHidden.value = true; };
const toggleSelma = () => { isSelmaOpen.value = !isSelmaOpen.value; };
const togglePengajuan = () => { isPengajuanOpen.value = !isPengajuanOpen.value; };

const changeMenu = (menuName) => {
  activeMenu.value = menuName;
  showDropdown.value = false;
  isMobileMenuOpen.value = false;
  
  if (menuName === 'pesanan') {
    originalTitle.value = "Pesanan Produk | Marketing SuperApps";
    isPengajuanOpen.value = true; 
    isSelmaOpen.value = false;
  } else if (menuName === 'selma_menu') {
    originalTitle.value = "Modul SELMA | Marketing SuperApps";
    isSelmaOpen.value = true;
    isPengajuanOpen.value = false;
  } else if (menuName === 'home') {
    originalTitle.value = "Dashboard | Marketing SuperApps";
    collapseAllModules();
  }
  
  // Update judul langsung jika tidak ada notifikasi aktif
  if (unreadNotifCount.value === 0) {
    document.title = originalTitle.value;
  }
};

const openChangePassword = () => {
  activeMenu.value = 'change_password';
  showDropdown.value = false;
  passForm.value = { old_password: '', new_password: '', confirm_password: '' };
  passMessage.value = '';
  originalTitle.value = "Change Password | Marketing SuperApps";
  if (unreadNotifCount.value === 0) {
    document.title = originalTitle.value;
  }
};

const fetchUser = async () => {
  try {
    const response = await fetch('/user');
    if (response.ok) {
      user.value = await response.json();
      firstName.value = user.value.name.split(' ')[0];
      if (sessionStorage.getItem('showWelcomeToast')) {
        showToast.value = true;
        sessionStorage.removeItem('showWelcomeToast'); 
        setTimeout(() => { showToast.value = false; }, 5000);
      }
    } else { router.push('/login'); }
  } catch (error) { router.push('/login'); }
};

const handleLogout = async () => {
  sessionStorage.setItem('showLogoutToast', 'true');

  try {
    await fetch('/logout', { 
      method: 'POST', 
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' } 
    });
  } catch (error) {}
  
  user.value = null; 
  clearInterval(titleInterval);

  setTimeout(() => {
    if (document.startViewTransition) {
      document.startViewTransition(async () => {
        await router.push('/login');
      });
    } else {
      router.push('/login');
    }
  }, 500); 
};

const submitPasswordChange = async () => {
  isSubmitting.value = true;
  passMessage.value = '';
  try {
    const response = await fetch('/change-password', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify(passForm.value)
    });
    const data = await response.json();
    if (response.ok) {
      isPassError.value = false;
      passMessage.value = "Password berhasil diubah!";
      passForm.value = { old_password: '', new_password: '', confirm_password: '' };
      setTimeout(() => { changeMenu('home'); }, 2000);
    } else {
      isPassError.value = true;
      passMessage.value = data.message || "Gagal mengubah password.";
    }
  } catch (error) {
    isPassError.value = true;
    passMessage.value = "Terjadi kesalahan sistem.";
  } finally { isSubmitting.value = false; }
};

const resetIdleTimer = () => {
  clearTimeout(idleTimer);
  idleTimer = setTimeout(() => { handleLogout(); }, IDLE_TIMEOUT);
};

onMounted(() => {
  if (localStorage.getItem('theme') === 'dark') {
    document.documentElement.style.backgroundColor = '#121212';
  } else {
    document.documentElement.style.backgroundColor = '#f8f9fa';
  }

  fetchUser();
  document.addEventListener('click', handleClickOutside);
  window.addEventListener('mousemove', resetIdleTimer);
  window.addEventListener('mousedown', resetIdleTimer);
  window.addEventListener('keydown', resetIdleTimer);
  window.addEventListener('touchstart', resetIdleTimer);
  resetIdleTimer();
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
  window.removeEventListener('mousemove', resetIdleTimer);
  window.removeEventListener('mousedown', resetIdleTimer);
  window.removeEventListener('keydown', resetIdleTimer);
  window.removeEventListener('touchstart', resetIdleTimer);
  clearTimeout(idleTimer);
  clearInterval(titleInterval);
});
</script>

<style scoped>
* { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; }
input, textarea, select { -webkit-user-select: auto; -moz-user-select: auto; -ms-user-select: auto; user-select: auto; }

.layout, .sidebar, .logo-container, .logo-wrapper, .logo-text, .icon-btn, .menu, .menu-item-dropdown,
.menu-divider, .arrow, .submenu-item, .active-submenu,
.main-content, .topbar, .topbar-left, .mobile-menu-btn, .topbar-icons button,
.user-profile-wrapper, .user-info-trigger, .user-text, .profile-nik, .karyawan-name,
.advanced-dropdown, .dropdown-header, .dropdown-header-text, .dropdown-user-nik, .dropdown-user-name,
.dropdown-divider, .dropdown-action-btn, .content-body, .dashboard-home, .page-title-home,
.dashboard-grid, .menu-card, .card-icon, .main-footer, svg, path, circle, polyline, line, rect,
.notification-wrapper, .notification-dropdown, .notif-header, .notif-date-picker, .notif-body, .notif-item, .notif-footer,
.btn-outline, .loading-container {
  transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, fill 0.3s ease, stroke 0.3s ease, box-shadow 0.3s ease;
}

.layout { display: flex; height: 100vh; position: relative; overflow: hidden; background-color: #f8f9fa; }
.text-danger { color: #E30613; }
.text-success { color: #28a745; }

.sidebar { width: 260px; background-color: #ffffff; border-right: 1px solid #ddd; z-index: 1000; display: flex; flex-direction: column;}
.logo-container { display: flex; align-items: center; justify-content: space-between; padding: 15px 10px; border-bottom: 1px solid #ddd; height: 60px; }
.logo-wrapper { display: flex; align-items: center; }
.logo-img { width: 28px; height: 28px; margin-right: 8px; object-fit: contain; }
.logo-text { font-weight: bold; color: #8c8eb5; font-size: 14px; }
.sidebar-icons { display: flex; gap: 2px; }
.icon-btn { background: none; border: none; cursor: pointer; padding: 4px; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #888;}
.icon-btn:hover { background: #e9ecef; }
.menu { padding: 10px 0; flex: 1; overflow-y: auto;}
.menu-item-dropdown { padding: 12px 20px; font-weight: 800; font-size: 12px; color: #E55A28; display: flex; align-items: center; justify-content: space-between; cursor: pointer; }
.menu-item-dropdown:hover { background: #f8f9fa; }
.menu-divider { border: 0; border-bottom: 1px solid #e2e8f0; margin: 5px 20px; }
.arrow { font-size: 10px; color: #666; transition: transform 0.3s ease;}
.arrow-down { transform: rotate(90deg); }

.submenu-list { display: flex; flex-direction: column; overflow: hidden;}
.submenu-item { padding: 10px 20px 10px 30px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; cursor: pointer; color: #444; }
.submenu-item:hover { background: #f1f1f1; }
.active-submenu { background-color: #e2e2e2; border-left: 3px solid #E30613; font-weight: bold; color: #111;}

.main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; overflow-x: hidden;}
.topbar { display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; background-color: #ffffff; border-bottom: 1px solid #ddd; min-height: 60px; }
.topbar-left { display: flex; align-items: center; gap: 15px;}
.mobile-menu-btn { display: none; background: none; border: none; font-size: 24px; cursor: pointer; color: #333; padding: 0;}

.topbar-icons { display: flex; flex-direction: row; align-items: center; gap: 8px; }
.icon-btn-top { position: relative; background: #e9ecef; border: none; border-radius: 50%; width: 35px; height: 35px; cursor: pointer; color: #333; display: flex; align-items: center; justify-content: center; }

.notification-wrapper { position: relative; }
.notif-badge { position: absolute; top: -3px; right: -3px; background-color: #E30613; color: white; font-size: 10px; font-weight: bold; border-radius: 50%; width: 16px; height: 16px; display: flex; align-items: center; justify-content: center; border: 2px solid white; }
.notification-dropdown { position: absolute; left: 0; top: 110%; background: white; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 320px; z-index: 100; overflow: hidden; display: flex; flex-direction: column; }
.notif-header { padding: 12px 15px; background: #fafafa; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
.notif-header h4 { margin: 0; font-size: 14px; color: #333; }
.notif-date-picker { padding: 4px 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; outline: none; background: #fff; color: #333; cursor: pointer;}
.notif-body { max-height: 300px; overflow-y: auto; background: #fff; }
.notif-empty { padding: 30px 15px; text-align: center; color: #888; font-size: 13px; display: flex; flex-direction: column; align-items: center; }
.notif-empty p { margin: 0;}
.notif-item { display: flex; gap: 12px; padding: 15px; border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background 0.2s; }
.notif-item:hover { background-color: #f8fafc; }
.notif-item.unread { background-color: #f0f7ff; } 
.notif-icon { padding-top: 2px; }
.notif-content { display: flex; flex-direction: column; gap: 4px; flex: 1; }
.notif-content strong { font-size: 13px; color: #222; }
.notif-content p { margin: 0; font-size: 12px; color: #555; line-height: 1.4; }
.notif-time { font-size: 11px; color: #999; margin-top: 2px; }
.notif-footer { padding: 10px; text-align: center; font-size: 13px; font-weight: 600; color: #0d6efd; background: #fafafa; border-top: 1px solid #e2e8f0; cursor: pointer; transition: 0.2s; }
.notif-footer:hover { background: #f1f5f9; color: #0a58ca; }

.user-profile-wrapper { position: relative; }
.user-info-trigger { display: flex; align-items: center; gap: 15px; cursor: pointer; padding: 5px 12px; border-radius: 8px; }
.user-info-trigger:hover { background-color: #f1f5f9; }
.user-text { text-align: right; font-size: 13px; }
.profile-nik { font-size: 14px; color: #333; }
.fw-normal { font-weight: normal; }
.karyawan-name { color: #888; }
.user-avatar { width: 35px; height: 35px; object-fit: contain; }
.advanced-dropdown { position: absolute; right: 0; top: 110%; background: white; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 260px; z-index: 100; overflow: hidden; }
.dropdown-header { display: flex; align-items: center; gap: 12px; padding: 15px; background: #fafafa; }
.dropdown-avatar-large { width: 45px; height: 45px; object-fit: contain; }
.dropdown-header-text { display: flex; flex-direction: column; }
.dropdown-user-nik { font-size: 14px; color: #333; }
.dropdown-user-name { font-size: 12px; color: #666; display: block; line-height: 1.2; }
.dropdown-divider { height: 1px; background-color: #e2e8f0; }
.dropdown-action-btn { width: 100%; text-align: left; padding: 12px 15px; background: none; border: none; cursor: pointer; font-size: 14px; color: #2d3748; display: flex; align-items: center; gap: 10px; }
.dropdown-action-btn:hover { background-color: #f8fafc; }
.logout-btn { color: #E30613 !important; }

.content-body { padding: 20px; display: flex; flex-direction: column; flex: 1; }

.header-action-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.btn-outline { background: white; border: 1px solid #ddd; color: #333; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; transition: 0.2s; }
.btn-outline:hover { background: #f8f9fa; border-color: #ccc; }

.dashboard-home { display: flex; flex-direction: column; gap: 20px; }
.page-title-home { font-size: 20px; font-weight: bold; color: #333; margin: 0; }
.dashboard-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 10px;}
.menu-card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 25px; cursor: pointer; display: flex; flex-direction: column; align-items: center; text-align: center; transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;}
.menu-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); border-color: #E30613; }
.card-icon { width: 60px; height: 60px; background: #fdf2f2; color: #E30613; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-bottom: 15px; }
.menu-card h3 { font-size: 16px; margin-bottom: 10px; color: #333; }
.menu-card p { font-size: 13px; color: #666; line-height: 1.5; margin: 0; }

.btn-green { background-color: #008000; color: white; border: none; padding: 0 15px; height: 35px; border-radius: 4px; font-size: 13px; font-weight: bold; cursor: pointer; transition: 0.2s;}
.btn-green:hover { background-color: #006400; }

.change-password-container { background: white; padding: 30px; border-radius: 8px; border: 1px solid #eee; max-width: 800px; }
.page-title { font-size: 16px; font-weight: 600; margin-top: 0; margin-bottom: 25px; color: #333; }
.password-form { display: flex; flex-direction: column; gap: 20px; }
.form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #444; }
.input-with-icon { position: relative; }
.input-with-icon input { width: 100%; padding: 10px 40px 10px 15px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; outline: none; background: #fff; color: #333; }
.input-with-icon input:focus { border-color: #E30613; }

.input-with-icon input:-webkit-autofill,
.input-with-icon input:-webkit-autofill:hover,
.input-with-icon input:-webkit-autofill:focus,
.input-with-icon input:-webkit-autofill:active {
  -webkit-box-shadow: 0 0 0 30px #fff inset !important;
  -webkit-text-fill-color: #333 !important;
  transition: background-color 5000s ease-in-out 0s;
}

.eye-icon { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; display: flex; align-items: center; justify-content: center; transition: color 0.3s ease; }
.eye-icon:hover { color: #333; }

.main-footer { margin-top: auto; padding-top: 30px; font-size: 12px; color: #666; }

.loading-container { display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f8f9fa; }
.loading-container.dark-mode { background-color: #121212 !important; }
.loading-text { font-size: 32px; font-weight: 800; color: #E30613; display: flex; align-items: center; }
.loader-o { display: inline-block; width: 28px; height: 28px; margin: 0 8px; border: 5px solid #E30613; border-right-color: transparent; border-radius: 50%; animation: spin 1s linear infinite; }
@keyframes spin { 100% { transform: rotate(360deg); } }

.page-fade-enter-active, .page-fade-leave-active { transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1); }
.page-fade-enter-from { opacity: 0; transform: translateY(15px); }
.page-fade-leave-to { opacity: 0; transform: translateY(-15px); }

.fade-screen-enter-active, .fade-screen-leave-active { transition: opacity 0.5s ease; }
.fade-screen-enter-from, .fade-screen-leave-to { opacity: 0; }

.slide-fade-down-enter-active, .slide-fade-down-leave-active { transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1); }
.slide-fade-down-enter-from, .slide-fade-down-leave-to { opacity: 0; transform: translateY(-15px); }

.submenu-slide-enter-active, .submenu-slide-leave-active { transition: all 0.3s ease; max-height: 250px; opacity: 1; }
.submenu-slide-enter-from, .submenu-slide-leave-to { max-height: 0; opacity: 0; transform: translateX(-5px); }

.slide-fade-enter-active, .slide-fade-leave-active { transition: all 0.5s ease; }
.slide-fade-enter-from, .slide-fade-leave-to { transform: translate(-50%, -20px); opacity: 0; }

.toast-notification { position: fixed; top: 25px; left: 50%; transform: translateX(-50%); background-color: #28a745; color: white; padding: 12px 25px; border-radius: 8px; display: flex; align-items: center; gap: 15px; z-index: 9999; }
.toast-icon { width: 32px; height: 32px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; justify-content: center; align-items: center; padding: 5px; }
.toast-icon svg { width: 100%; height: 100%; opacity: 0; animation: checkPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; animation-delay: 0.5s; }
@keyframes checkPop { 0% { transform: scale(0); opacity: 0; } 50% { transform: scale(1.3); opacity: 1; } 100% { transform: scale(1); opacity: 1; } }
.toast-content { display: flex; flex-direction: column; font-size: 14px; }
.toast-title { font-size: 16px; margin-bottom: 2px; display: block; }
.toast-subtitle { display: block; }

/* TEMA DARK MODE */
.dark-mode { background-color: #121212 !important; }
.dark-mode .sidebar { background-color: #1e1e1e !important; border-right-color: #333 !important; }
.dark-mode .topbar { background-color: #1e1e1e !important; border-bottom-color: #333 !important; }
.dark-mode .logo-text { color: #bbb !important; }
.dark-mode .menu-item-dropdown { color: #ff8a65 !important; }
.dark-mode .menu-item-dropdown:hover { background-color: #2c2c2c !important; }
.dark-mode .menu-divider { border-bottom-color: #333 !important; }
.dark-mode .submenu-item { color: #ccc !important; }
.dark-mode .submenu-item:hover { background-color: #2c2c2c !important; }
.dark-mode .active-submenu { background-color: #333 !important; color: #fff !important; border-left-color: #E30613 !important; }
.dark-mode .icon-btn-top { background-color: #333 !important; color: #fff !important; }
.dark-mode .icon-btn-top:hover { background-color: #444 !important; }
.dark-mode .icon-btn { color: #aaa !important; }
.dark-mode .icon-btn:hover { background-color: #333 !important; }
.dark-mode .mobile-menu-btn { color: #e0e0e0 !important; }

.dark-mode .notification-dropdown { background-color: #1e1e1e !important; border-color: #333 !important; }
.dark-mode .notif-header { background-color: #2c2c2c !important; border-bottom-color: #444 !important; }
.dark-mode .notif-header h4 { color: #e0e0e0 !important; }
.dark-mode .notif-date-picker { background-color: #1e1e1e !important; border-color: #444 !important; color: #e0e0e0 !important; }
.dark-mode .notif-body { background-color: #1e1e1e !important; }
.dark-mode .notif-empty { color: #aaa !important; }
.dark-mode .notif-item { border-bottom-color: #333 !important; }
.dark-mode .notif-item:hover { background-color: #2c2c2c !important; }
.dark-mode .notif-item.unread { background-color: rgba(33, 150, 243, 0.1) !important; }
.dark-mode .notif-content strong { color: #e0e0e0 !important; }
.dark-mode .notif-content p { color: #aaa !important; }
.dark-mode .notif-footer { background-color: #2c2c2c !important; border-top-color: #444 !important; color: #63a4ff !important; }
.dark-mode .notif-footer:hover { background-color: #383838 !important; }
.dark-mode .notif-badge { border-color: #1e1e1e !important; }

.dark-mode .user-info-trigger:hover { background-color: #2c2c2c !important; }
.dark-mode .profile-nik { color: #e0e0e0 !important; }
.dark-mode .karyawan-name { color: #aaa !important; }
.dark-mode .advanced-dropdown { background-color: #1e1e1e !important; border-color: #333 !important; }
.dark-mode .dropdown-header { background-color: #2c2c2c !important; }
.dark-mode .dropdown-user-nik { color: #e0e0e0 !important; }
.dark-mode .dropdown-user-name { color: #aaa !important; }
.dark-mode .dropdown-divider { background-color: #333 !important; }
.dark-mode .dropdown-action-btn { color: #e0e0e0 !important; }
.dark-mode .dropdown-action-btn:hover { background-color: #333 !important; }
.dark-mode .dropdown-action-btn svg { stroke: #e0e0e0 !important; }
.dark-mode .logout-btn svg { stroke: #E30613 !important; }

.dark-mode .page-title-home { color: #e0e0e0 !important; }
.dark-mode .btn-outline { background: transparent !important; border-color: #555 !important; color: #e0e0e0 !important; }
.dark-mode .btn-outline:hover { background: #2c2c2c !important; }
.dark-mode .menu-card { background: #1e1e1e !important; border-color: #333 !important; }
.dark-mode .menu-card:hover { border-color: #ff8a65 !important; }
.dark-mode .card-icon { background: #333 !important; color: #ff8a65 !important; }
.dark-mode .menu-card h3 { color: #e0e0e0 !important; }
.dark-mode .menu-card p { color: #aaa !important; }

.dark-mode .change-password-container { background-color: #1e1e1e !important; border-color: #333 !important; }
.dark-mode .page-title { color: #e0e0e0 !important; }
.dark-mode .form-group label { color: #bbb !important; }
.dark-mode .input-with-icon input { background-color: #2c2c2c !important; color: #e0e0e0 !important; border-color: #444 !important; }

.dark-mode .input-with-icon input:-webkit-autofill,
.dark-mode .input-with-icon input:-webkit-autofill:hover,
.dark-mode .input-with-icon input:-webkit-autofill:focus,
.dark-mode .input-with-icon input:-webkit-autofill:active {
  -webkit-box-shadow: 0 0 0 30px #2c2c2c inset !important;
  -webkit-text-fill-color: #e0e0e0 !important;
  transition: background-color 5000s ease-in-out 0s;
}

.dark-mode .eye-icon { color: #888; }
.dark-mode .eye-icon:hover { color: #e0e0e0; }

.dark-mode .main-footer { color: #888 !important; }

@media (min-width: 769px) { .sidebar.sidebar-hidden { margin-left: -260px; } .desktop-show { display: block !important; } }
@media (max-width: 768px) {
  .mobile-menu-btn { display: block; }
  .topbar-icons, .user-text { display: none; } 
  .sidebar { position: fixed; left: -260px; top: 0; bottom: 0; transition: left 0.3s ease; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
  .sidebar-open { left: 0; }
  .sidebar-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999; }
  .advanced-dropdown { width: 220px; right: 20px; }
  .notification-dropdown { left: auto; right: -50px; width: 300px;} 
}
</style>

<style>
.disable-transitions, .disable-transitions * {
  transition: none !important;
}
::view-transition-old(root),
::view-transition-new(root) {
  animation: none;
  mix-blend-mode: normal;
}
</style>