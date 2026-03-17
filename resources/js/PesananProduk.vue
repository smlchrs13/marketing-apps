<template>
  <div class="pesanan-module" :class="{ 'dark-mode': isDarkMode }">
    
    <div class="status-cards-container">
      <div class="status-card border-blue">
        <div class="card-content">
          <span class="card-title">Total Pengajuan</span>
          <span class="card-count">{{ totalRecords }}</span>
        </div>
        <div class="card-icon bg-blue-light">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2196F3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        </div>
      </div>
      
      <div class="status-card border-green">
        <div class="card-content">
          <span class="card-title">Disetujui</span>
          <span class="card-count">{{ countDisetujui }}</span>
        </div>
        <div class="card-icon bg-green-light">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
      </div>

      <div class="status-card border-blue">
        <div class="card-content">
          <span class="card-title">Dalam Verifikasi</span>
          <span class="card-count">{{ countVerifikasi }}</span>
        </div>
        <div class="card-icon bg-blue-light">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2196F3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
      </div>

      <div class="status-card border-yellow">
        <div class="card-content">
          <span class="card-title">Perlu Revisi</span>
          <span class="card-count">{{ countRevisi }}</span>
        </div>
        <div class="card-icon bg-yellow-light">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d39e00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        </div>
      </div>
    </div>

    <div class="header-action-row">
      <h2 class="page-title">Daftar Ajuan Produk</h2>
      <div class="header-buttons">
        <button class="btn-outline" @click="resetFilters">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
          Reset Filter
        </button>

        <button class="btn-orange" @click="openAjuanMenu">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          Buat Ajuan Baru
        </button>
      </div>
    </div>

    <transition name="slide-fade-down">
      <div class="active-filter-banner" v-if="isFilterActive">
        <div class="banner-left">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
          <span>Menampilkan {{ filteredPesanan.length }} dari {{ pesananList.length }} total pengajuan</span>
        </div>
        <span class="reset-link" @click="resetFilters">Tampilkan Semua</span>
      </div>
    </transition>

    <div class="filter-action-bar">
      
      <div class="filter-group" ref="kotaDropdownRef">
        <label class="filter-label">Semua Kota</label>
        <div class="custom-multiselect">
          <div class="input-control full-width multiselect-header" @click="showKotaDropdown = !showKotaDropdown">
            <span class="multiselect-text">
              {{ filterKota.length === 0 ? 'Semua Kota' : filterKota.length + ' Kota Dipilih' }}
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-arrow" :class="{'open': showKotaDropdown}"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <transition name="slide-fade-down">
            <div class="multiselect-options" v-show="showKotaDropdown">
              <label class="option-item">
                <input type="checkbox" :checked="filterKota.length === 0" @change="toggleSemuaKota" />
                <span class="option-text fw-bold">Semua Kota</span>
              </label>
              <div class="options-divider"></div>
              <label class="option-item" v-for="kota in staticKota" :key="kota">
                <input type="checkbox" :value="kota" v-model="filterKota" />
                <span class="option-text">{{ kota }}</span>
              </label>
            </div>
          </transition>
        </div>
      </div>

      <div class="filter-group" ref="unitDropdownRef">
        <label class="filter-label">Semua Unit</label>
        <div class="custom-multiselect">
          <div class="input-control full-width multiselect-header" @click="showUnitDropdown = !showUnitDropdown">
            <span class="multiselect-text">
              {{ filterUnit.length === 0 ? 'Semua Unit' : filterUnit.length + ' Unit Dipilih' }}
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-arrow" :class="{'open': showUnitDropdown}"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <transition name="slide-fade-down">
            <div class="multiselect-options" v-show="showUnitDropdown">
              <label class="option-item">
                <input type="checkbox" :checked="filterUnit.length === 0" @change="toggleSemuaUnit" />
                <span class="option-text fw-bold">Semua Unit</span>
              </label>
              <div class="options-divider"></div>
              <label class="option-item" v-for="unit in staticUnit" :key="unit">
                <input type="checkbox" :value="unit" v-model="filterUnit" />
                <span class="option-text">{{ unit }}</span>
              </label>
            </div>
          </transition>
        </div>
      </div>

      <div class="filter-group" ref="lembagaDropdownRef">
        <label class="filter-label">Semua Lembaga</label>
        <div class="custom-multiselect">
          <div class="input-control full-width multiselect-header" @click="showLembagaDropdown = !showLembagaDropdown">
            <span class="multiselect-text">
              {{ filterLembaga.length === 0 ? 'Semua Lembaga' : filterLembaga.length + ' Lembaga Dipilih' }}
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-arrow" :class="{'open': showLembagaDropdown}"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <transition name="slide-fade-down">
            <div class="multiselect-options" v-show="showLembagaDropdown">
              <label class="option-item">
                <input type="checkbox" :checked="filterLembaga.length === 0" @change="toggleSemuaLembaga" />
                <span class="option-text fw-bold">Semua Lembaga</span>
              </label>
              <div class="options-divider"></div>
              <label class="option-item" v-for="l in masterLembaga" :key="l.id">
                <input type="checkbox" :value="l.nama_lembaga" v-model="filterLembaga" />
                <span class="option-text">{{ l.nama_lembaga }}</span>
              </label>
            </div>
          </transition>
        </div>
      </div>

      <div class="filter-group" ref="kelasDropdownRef">
        <label class="filter-label">Semua Tingkat Kelas</label>
        <div class="custom-multiselect">
          <div class="input-control full-width multiselect-header" @click="showKelasDropdown = !showKelasDropdown">
            <span class="multiselect-text">
              {{ filterKelas.length === 0 ? 'Semua Tingkat Kelas' : filterKelas.length + ' Kelas Dipilih' }}
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-arrow" :class="{'open': showKelasDropdown}"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <transition name="slide-fade-down">
            <div class="multiselect-options" v-show="showKelasDropdown">
              <label class="option-item">
                <input type="checkbox" :checked="filterKelas.length === 0" @change="toggleSemuaKelas" />
                <span class="option-text fw-bold">Semua Tingkat Kelas</span>
              </label>
              <div class="options-divider"></div>
              <label class="option-item" v-for="k in masterKelas" :key="k.id">
                <input type="checkbox" :value="k.nama_kelas" v-model="filterKelas" />
                <span class="option-text">{{ k.nama_kelas }}</span>
              </label>
            </div>
          </transition>
        </div>
      </div>

      <div class="filter-group" ref="tahunDropdownRef">
        <label class="filter-label">Semua Tahun Ajaran</label>
        <div class="custom-multiselect">
          <div class="input-control full-width multiselect-header" @click="showTahunDropdown = !showTahunDropdown">
            <span class="multiselect-text">
              {{ filterTahun.length === 0 ? 'Semua Tahun Ajaran' : filterTahun.length + ' Tahun Dipilih' }}
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-arrow" :class="{'open': showTahunDropdown}"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <transition name="slide-fade-down">
            <div class="multiselect-options" v-show="showTahunDropdown">
              <label class="option-item">
                <input type="checkbox" :checked="filterTahun.length === 0" @change="toggleSemuaTahun" />
                <span class="option-text fw-bold">Semua Tahun Ajaran</span>
              </label>
              <div class="options-divider"></div>
              <label class="option-item" v-for="t in masterTahun" :key="t.id">
                <input type="checkbox" :value="t.tahun_ajaran" v-model="filterTahun" />
                <span class="option-text">{{ t.tahun_ajaran }}</span>
              </label>
            </div>
          </transition>
        </div>
      </div>

      <div class="filter-group" ref="jenisDropdownRef">
        <label class="filter-label">Semua Jenis Ajuan</label>
        <div class="custom-multiselect">
          <div class="input-control full-width multiselect-header" @click="showJenisDropdown = !showJenisDropdown">
            <span class="multiselect-text">
              {{ filterJenis.length === 0 ? 'Semua Jenis Ajuan' : filterJenis.length + ' Jenis Dipilih' }}
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-arrow" :class="{'open': showJenisDropdown}"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <transition name="slide-fade-down">
            <div class="multiselect-options" v-show="showJenisDropdown">
              <label class="option-item">
                <input type="checkbox" :checked="filterJenis.length === 0" @change="toggleSemuaJenis" />
                <span class="option-text fw-bold">Semua Jenis Ajuan</span>
              </label>
              <div class="options-divider"></div>
              <label class="option-item" v-for="j in masterJenis" :key="j.id">
                <input type="checkbox" :value="j.nama_jenis_ajuan" v-model="filterJenis" />
                <span class="option-text">{{ j.nama_jenis_ajuan }}</span>
              </label>
            </div>
          </transition>
        </div>
      </div>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th style="width: 50px;">NO.</th>
            <th @click="sortBy('no_surat')" class="sortable"><div class="th-content"><span>NO. SURAT</span><span class="sort-icon" :class="{'active-sort': sortKey === 'no_surat'}">{{ getSortIcon('no_surat') }}</span></div></th>
            <th @click="sortBy('kota')" class="sortable"><div class="th-content"><span>KOTA</span><span class="sort-icon" :class="{'active-sort': sortKey === 'kota'}">{{ getSortIcon('kota') }}</span></div></th>
            <th @click="sortBy('unit')" class="sortable"><div class="th-content"><span>UNIT</span><span class="sort-icon" :class="{'active-sort': sortKey === 'unit'}">{{ getSortIcon('unit') }}</span></div></th>
            <th @click="sortBy('generik_produk')" class="sortable"><div class="th-content"><span>GENERIK PRODUK</span><span class="sort-icon" :class="{'active-sort': sortKey === 'generik_produk'}">{{ getSortIcon('generik_produk') }}</span></div></th>
            <th @click="sortBy('tahun_ajaran')" class="sortable"><div class="th-content"><span>TAHUN AJARAN</span><span class="sort-icon" :class="{'active-sort': sortKey === 'tahun_ajaran'}">{{ getSortIcon('tahun_ajaran') }}</span></div></th>
            <th @click="sortBy('nama_instansi')" class="sortable"><div class="th-content"><span>NAMA INSTANSI</span><span class="sort-icon" :class="{'active-sort': sortKey === 'nama_instansi'}">{{ getSortIcon('nama_instansi') }}</span></div></th>
            <th @click="sortBy('kelas')" class="sortable"><div class="th-content"><span>KELAS</span><span class="sort-icon" :class="{'active-sort': sortKey === 'kelas'}">{{ getSortIcon('kelas') }}</span></div></th>
            <th @click="sortBy('status_pengajuan')" class="sortable"><div class="th-content"><span>STATUS</span><span class="sort-icon" :class="{'active-sort': sortKey === 'status_pengajuan'}">{{ getSortIcon('status_pengajuan') }}</span></div></th>
            <th @click="sortBy('jenis_ajuan')" class="sortable"><div class="th-content"><span>JENIS AJUAN</span><span class="sort-icon" :class="{'active-sort': sortKey === 'jenis_ajuan'}">{{ getSortIcon('jenis_ajuan') }}</span></div></th>
            <th style="text-align: center;">AKSI</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in paginatedPesanan" :key="item.id">
            <td>{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
            <td>{{ item.no_surat || '-' }}</td>
            <td>{{ item.kota || '-' }}</td>
            <td class="text-blue-link">{{ item.unit || '-' }}</td>
            <td>{{ item.generik_produk || '-' }}</td>
            <td>{{ item.tahun_ajaran || '-' }}</td>
            <td>{{ item.nama_instansi || '-' }}</td>
            <td>{{ item.kelas || '-' }}</td>
            <td>
              <span :class="['status-badge-new', getBadgeClass(item.status_pengajuan)]">
                {{ item.status_pengajuan || '-' }}
              </span>
            </td>
            <td>{{ item.jenis_ajuan || '-' }}</td>
            <td style="text-align: center;">
              <button class="action-lihat-btn" @click="showComingSoon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                Lihat
              </button>
            </td>
          </tr>
          <tr v-if="paginatedPesanan.length === 0">
            <td colspan="11" style="text-align:center; padding: 30px;">Belum ada data pengajuan pesanan produk.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="table-footer-controls">
      <div class="pagination-container">
        <div class="record-info">
          Records {{ totalRecords === 0 ? 0 : startRecord }} - {{ endRecord }} of {{ totalRecords }}
        </div>
        <div class="pagination-controls">
          <span>Records per page</span>
          <select v-model="itemsPerPage">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
          <button class="page-btn" @click="currentPage--" :disabled="currentPage === 1">&lt;</button>
          <button class="page-btn active-page">{{ currentPage }}</button>
          <button class="page-btn" @click="currentPage++" :disabled="currentPage === totalPages || totalPages === 0">&gt;</button>
        </div>
      </div>
    </div>

    <transition name="smooth-modal">
      <div class="modal-backdrop" v-if="showAjuanMenu" @click.self="closeAjuanMenu">
        <div class="modal-card">
          <button class="modal-close" @click="closeAjuanMenu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
          </button>
          
          <h3 class="modal-title">Ajuan Produk Apa?</h3>
          <p class="modal-subtitle">Pilih jenis ajuan produk yang ingin Anda buat</p>
          
          <div class="ajuan-grid">
            <div class="ajuan-option" @click="pilihAjuan('Produk Khusus')">
              <div class="ajuan-icon icon-blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2196F3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
              </div>
              <h4>Produk Khusus</h4>
            </div>
            
            <div class="ajuan-option" @click="pilihAjuan('TOBK Promosi')">
              <div class="ajuan-icon icon-orange">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FF6600" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8"></path><line x1="12" y1="17" x2="12" y2="21"></line><path d="M7 4h10v5.5c0 2.5-2 4.5-5 4.5s-5-2-5-4.5V4z"></path><path d="M7 6H4a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h3"></path><path d="M17 6h3a2 2 0 0 1 2 2v1a2 2 0 0 1-2 2h-3"></path></svg>
              </div>
              <h4>TOBK Promosi</h4>
            </div>
          </div>
        </div>
      </div>
    </transition>

  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  isDarkMode: Boolean
});

const pesananList = ref([]);

const masterLembaga = ref([{ id: 1, nama_lembaga: 'Instansi' }, { id: 2, nama_lembaga: 'Sekolah' }]);
const masterKelas = ref([{ id: 1, nama_kelas: '3 SD' }, { id: 2, nama_kelas: '4 SD' }, { id: 3, nama_kelas: '5 SD' }, { id: 4, nama_kelas: '6 SD' }, { id: 5, nama_kelas: '7 SMP' }, { id: 6, nama_kelas: '8 SMP' }, { id: 7, nama_kelas: '9 SMP' }, { id: 8, nama_kelas: '10 SMA' }, { id: 9, nama_kelas: '11 SMA' }, { id: 10, nama_kelas: '12 SMA' }, { id: 11, nama_kelas: 'Gapyear' }]);
const masterTahun = ref([{ id: 1, tahun_ajaran: '2024/2025' }, { id: 2, tahun_ajaran: '2025/2026' }, { id: 3, tahun_ajaran: '2026/2027' }, { id: 4, tahun_ajaran: '2027/2028' }, { id: 5, tahun_ajaran: '2028/2029' }, { id: 6, tahun_ajaran: '2029/2030' }]);
const masterJenis = ref([{ id: 1, nama_jenis_ajuan: 'Produk Khusus' }, { id: 2, nama_jenis_ajuan: 'TOBK Promosi' }]);

const staticKota = ['Baturaja', 'Indralaya', 'Muara Enim'];
const staticUnit = ['Ahmad Yani - Baturaja', 'Indralaya', 'Ahmad Yani - Muara Enim', 'Muara Enim'];

// === PERBAIKAN: Semua filter sekarang menggunakan Array (Multi-Select) ===
const filterKota = ref([]);
const filterUnit = ref([]);
const filterLembaga = ref([]);
const filterKelas = ref([]); 
const filterTahun = ref([]);
const filterJenis = ref([]);

// State Dropdown
const showKotaDropdown = ref(false);
const showUnitDropdown = ref(false);
const showLembagaDropdown = ref(false);
const showKelasDropdown = ref(false);
const showTahunDropdown = ref(false);
const showJenisDropdown = ref(false);

// Refs DOM
const kotaDropdownRef = ref(null);
const unitDropdownRef = ref(null);
const lembagaDropdownRef = ref(null);
const kelasDropdownRef = ref(null);
const tahunDropdownRef = ref(null);
const jenisDropdownRef = ref(null);

const sortKey = ref('');
const sortOrder = ref('asc');
const currentPage = ref(1);
const itemsPerPage = ref(10);
const showAjuanMenu = ref(false);

const fetchData = async () => {
  try {
    const response = await fetch('/api/pesanan');
    if (response.ok) {
      pesananList.value = await response.json();
    }
  } catch(e) { console.error("Gagal mengambil data pesanan", e); }
};

const fetchMasterData = async () => {
  try {
    const response = await fetch('/api/master-data');
    if (response.ok) {
      const data = await response.json();
      if(data.lembaga && data.lembaga.length > 0) masterLembaga.value = data.lembaga;
      if(data.kelas && data.kelas.length > 0) masterKelas.value = data.kelas;
      if(data.tahun && data.tahun.length > 0) masterTahun.value = data.tahun;
      if(data.jenis && data.jenis.length > 0) masterJenis.value = data.jenis;
    }
  } catch(e) { 
    console.error("Gagal koneksi API Database. Menggunakan data lokal.", e); 
  }
};

const handleClickOutside = (event) => {
  if (kotaDropdownRef.value && !kotaDropdownRef.value.contains(event.target)) showKotaDropdown.value = false;
  if (unitDropdownRef.value && !unitDropdownRef.value.contains(event.target)) showUnitDropdown.value = false;
  if (lembagaDropdownRef.value && !lembagaDropdownRef.value.contains(event.target)) showLembagaDropdown.value = false;
  if (kelasDropdownRef.value && !kelasDropdownRef.value.contains(event.target)) showKelasDropdown.value = false;
  if (tahunDropdownRef.value && !tahunDropdownRef.value.contains(event.target)) showTahunDropdown.value = false;
  if (jenisDropdownRef.value && !jenisDropdownRef.value.contains(event.target)) showJenisDropdown.value = false;
};

onMounted(() => {
  document.title = "Pesanan Produk | Marketing SuperApps";
  fetchData();
  fetchMasterData();
  document.addEventListener('click', handleClickOutside); 
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside); 
});

// Fungsi Reset Masing-Masing
const toggleSemuaKota = (e) => { if (e.target.checked) filterKota.value = []; };
const toggleSemuaUnit = (e) => { if (e.target.checked) filterUnit.value = []; };
const toggleSemuaLembaga = (e) => { if (e.target.checked) filterLembaga.value = []; };
const toggleSemuaKelas = (e) => { if (e.target.checked) filterKelas.value = []; };
const toggleSemuaTahun = (e) => { if (e.target.checked) filterTahun.value = []; };
const toggleSemuaJenis = (e) => { if (e.target.checked) filterJenis.value = []; };

const openAjuanMenu = () => { showAjuanMenu.value = true; };
const closeAjuanMenu = () => { showAjuanMenu.value = false; };
const pilihAjuan = (jenis) => {
  closeAjuanMenu();
  alert(`Anda memilih jenis: ${jenis}\n\n(Formulir akan segera dibuat pada tahap selanjutnya!)`);
};

// Update filter active check to arrays
const isFilterActive = computed(() => {
  return filterKota.value.length > 0 || 
         filterUnit.value.length > 0 || 
         filterLembaga.value.length > 0 || 
         filterKelas.value.length > 0 ||
         filterTahun.value.length > 0 || 
         filterJenis.value.length > 0;
});

const resetFilters = () => {
  filterKota.value = [];
  filterUnit.value = [];
  filterLembaga.value = [];
  filterKelas.value = []; 
  filterTahun.value = [];
  filterJenis.value = [];
};

const countDisetujui = computed(() => pesananList.value.filter(item => item.status_pengajuan === 'Disetujui').length);
const countVerifikasi = computed(() => pesananList.value.filter(item => item.status_pengajuan?.includes('Verifikasi') || item.status_pengajuan === 'Kirim').length);
const countRevisi = computed(() => pesananList.value.filter(item => item.status_pengajuan === 'Revisi' || item.status_pengajuan === 'Ditolak').length);

const sortBy = (key) => {
  if (sortKey.value === key) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortKey.value = key;
    sortOrder.value = 'asc';
  }
};

const getSortIcon = (key) => {
  if (sortKey.value === key) return sortOrder.value === 'asc' ? '↑' : '↓';
  return '↕'; 
};

// Logika penyaringan pintar menggunakan Array.includes()
const filteredPesanan = computed(() => {
  let result = pesananList.value.filter(item => {
    const mKota = filterKota.value.length === 0 || filterKota.value.includes(String(item.kota));
    const mUnit = filterUnit.value.length === 0 || filterUnit.value.includes(String(item.unit));
    const mLembaga = filterLembaga.value.length === 0 || filterLembaga.value.includes(String(item.lembaga));
    const mKelas = filterKelas.value.length === 0 || filterKelas.value.includes(String(item.kelas)); 
    const mTahun = filterTahun.value.length === 0 || filterTahun.value.includes(String(item.tahun_ajaran));
    const mJenis = filterJenis.value.length === 0 || filterJenis.value.includes(String(item.jenis_ajuan));
    
    return mKota && mUnit && mLembaga && mKelas && mTahun && mJenis;
  });

  if (sortKey.value) {
    result.sort((a, b) => {
      let valA = a[sortKey.value] || '';
      let valB = b[sortKey.value] || '';
      if (sortOrder.value === 'asc') {
        return valA.toString().localeCompare(valB.toString());
      } else {
        return valB.toString().localeCompare(valA.toString());
      }
    });
  }
  return result;
});

const totalRecords = computed(() => filteredPesanan.value.length);
const totalPages = computed(() => Math.ceil(totalRecords.value / itemsPerPage.value));
const startRecord = computed(() => (currentPage.value - 1) * itemsPerPage.value + 1);
const endRecord = computed(() => Math.min(currentPage.value * itemsPerPage.value, totalRecords.value));

const paginatedPesanan = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return filteredPesanan.value.slice(start, end);
});

watch([filterKota, filterUnit, filterLembaga, filterKelas, filterTahun, filterJenis, itemsPerPage], () => {
  currentPage.value = 1;
}, { deep: true });

const getBadgeClass = (status) => {
  if (!status) return 'bg-abu';
  const st = status.toLowerCase();
  if (st === 'draft') return 'bg-abu';
  if (st.includes('kirim') || st.includes('verifikasi')) return 'bg-biru-muda';
  if (st === 'disetujui') return 'bg-hijau-muda';
  if (st === 'ditolak' || st === 'revisi') return 'bg-merah-muda';
  return 'bg-abu';
};

const showComingSoon = () => {
  alert("Fitur ini akan segera dibuat pada tahap selanjutnya!");
};
</script>

<style scoped>
.pesanan-module, .status-card, .card-content, .card-title, .card-count, .card-icon,
.header-action-row, .page-title, .btn-orange, .btn-outline,
.filter-action-bar, .filter-group, .filter-label, .input-with-icon-left input, .input-control,
.table-container, table, th, td, tr, .th-content, .sort-icon, .status-badge-new, .action-lihat-btn,
.table-footer-controls, .pagination-container, .record-info, .pagination-controls, 
.pagination-controls select, .page-btn, svg, path, circle, polyline, line,
.custom-multiselect, .multiselect-header, .multiselect-options, .option-item, .options-divider {
  transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, fill 0.3s ease, stroke 0.3s ease, box-shadow 0.3s ease;
}

.pesanan-module { flex: 1; display: flex; flex-direction: column; position: relative;}

.status-cards-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 25px; }
.status-card { background: #fff; border-radius: 8px; padding: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03); border: 1px solid #eee; }
.status-card.border-blue { border-color: #d0e8fc; }
.status-card.border-green { border-color: #d4edda; }
.status-card.border-yellow { border-color: #fff3cd; }

.card-content { display: flex; flex-direction: column; }
.card-title { font-size: 13px; color: #666; margin-bottom: 5px; font-weight: 500; }
.card-count { font-size: 24px; font-weight: 800; color: #222; }

.card-icon { width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; }
.bg-blue-light { background-color: #e6f2ff; }
.bg-green-light { background-color: #e6f9ed; }
.bg-yellow-light { background-color: #fff8e1; }

.header-action-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.page-title { font-size: 18px; font-weight: 600; color: #333; margin: 0; }
.header-buttons { display: flex; gap: 10px; align-items: center; }

.btn-outline { background: white; border: 1px solid #ddd; color: #333; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.2s; }
.btn-outline:hover { background: #f8f9fa; border-color: #ccc; }

.btn-orange { background-color: #FF6600; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.2s;}
.btn-orange:hover { background-color: #e65c00; }

.active-filter-banner { background-color: #e6f2ff; border: 1px solid #b6d4fe; padding: 12px 15px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.banner-left { display: flex; align-items: center; gap: 8px; color: #0d6efd; font-size: 13px; font-weight: 500; }
.reset-link { color: #0d6efd; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.2s; }
.reset-link:hover { text-decoration: underline; color: #0a58ca; }

.slide-fade-down-enter-active, .slide-fade-down-leave-active { transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1); }
.slide-fade-down-enter-from, .slide-fade-down-leave-to { opacity: 0; transform: translateY(-10px); }

.filter-action-bar { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 20px; background: #fdfdfd; padding: 15px; border-radius: 8px; border: 1px solid #eee; }
.filter-group { display: flex; flex-direction: column; gap: 6px; }
.filter-label { font-size: 12px; color: #666; font-weight: 500; }
.input-control { padding: 8px 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; outline: none; color: #333; background-color: #fff; cursor: pointer; }
.full-width { width: 100%; }

.custom-multiselect { position: relative; width: 100%; }
.multiselect-header { display: flex; justify-content: space-between; align-items: center; cursor: pointer; user-select: none; }
.multiselect-text { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 10px;}
.dropdown-arrow { transition: transform 0.3s ease; color: #888;}
.dropdown-arrow.open { transform: rotate(180deg); }

.multiselect-options {
  position: absolute; top: calc(100% + 5px); left: 0; right: 0;
  background: white; border: 1px solid #ddd; border-radius: 6px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 50;
  max-height: 250px; overflow-y: auto; padding: 5px 0;
}
.option-item { display: flex; align-items: center; padding: 8px 12px; cursor: pointer; transition: 0.2s; margin: 0;}
.option-item:hover { background: #f8f9fa; }
.option-item input[type="checkbox"] { margin-right: 10px; cursor: pointer; width: 15px; height: 15px;}
.option-text { font-size: 13px; color: #444; }
.fw-bold { font-weight: 600; color: #222; }
.options-divider { height: 1px; background: #eee; margin: 5px 0; }

.table-container { background: white; border: 1px solid #eee; border-radius: 8px 8px 0 0; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; white-space: nowrap; }
th, td { border-bottom: 1px solid #f0f0f0; padding: 14px 15px; text-align: left; font-size: 13px; }
th { background-color: #f9fafc; color: #777; font-size: 12px; text-transform: uppercase; font-weight: 600; }
td { color: #444; }

.sortable { cursor: pointer; }
.sortable:hover { background-color: #e9ecef; }
.th-content { display: flex; justify-content: space-between; align-items: center; width: 100%; }
.sort-icon { color: #bbb; font-size: 14px; margin-left: 10px; font-weight: bold; }
.active-sort { color: #E30613; }

.text-blue-link { color: #2196F3; cursor: pointer; }
.text-blue-link:hover { text-decoration: underline; }

.status-badge-new { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
.bg-abu { background-color: #f1f3f5; color: #555; }
.bg-biru-muda { background-color: #e6f0ff; color: #0d6efd; }
.bg-hijau-muda { background-color: #e6f9ed; color: #198754; }
.bg-merah-muda { background-color: #fde8e8; color: #dc3545; }

.action-lihat-btn { background: none; border: none; cursor: pointer; color: #555; font-size: 13px; display: flex; align-items: center; justify-content: center; margin: 0 auto; transition: color 0.2s;}
.action-lihat-btn:hover { color: #0d6efd; }

.table-footer-controls { margin-top: 0; } 
.pagination-container { display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; background-color: #fff; border: 1px solid #eee; border-top: none; border-radius: 0 0 8px 8px; font-size: 13px; color: #555; }
.pagination-controls { display: flex; align-items: center; gap: 8px; }
.pagination-controls select { padding: 4px 8px; border: 1px solid #ddd; border-radius: 4px; outline: none; cursor: pointer; background: #fff; }
.page-btn { padding: 4px 10px; border: 1px solid #ddd; background: #fff; border-radius: 4px; cursor: pointer; color: #333;}
.page-btn:hover:not(:disabled) { background: #f1f3f5; }
.page-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.page-btn.active-page { background: #e6f0ff; color: #0d6efd; border-color: #b6d4fe; font-weight: bold; pointer-events: none; }

.modal-backdrop {
  position: fixed; top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  display: flex; justify-content: center; align-items: center;
  z-index: 9999;
}

.modal-card {
  background: white; width: 100%; max-width: 500px;
  padding: 30px; border-radius: 12px; box-shadow: 0 15px 30px rgba(0,0,0,0.15);
  position: relative; text-align: left;
}

.modal-close {
  position: absolute; top: 15px; right: 15px; background: none; border: none;
  color: #888; cursor: pointer; padding: 5px; border-radius: 50%; transition: 0.2s;
}
.modal-close:hover { background: #f1f3f5; color: #333; }

.modal-title { font-size: 20px; font-weight: 700; color: #222; margin: 0 0 5px 0; }
.modal-subtitle { font-size: 14px; color: #777; margin: 0 0 25px 0; }

.ajuan-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

.ajuan-option {
  border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px 15px;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  cursor: pointer; transition: all 0.3s ease; text-align: center;
}
.ajuan-option:hover { border-color: #2196F3; transform: translateY(-3px); box-shadow: 0 8px 15px rgba(33, 150, 243, 0.1); }
.ajuan-option:hover .icon-blue { background-color: #d0e8fc; }
.ajuan-option:hover .icon-orange { background-color: #ffe0cc; }

.ajuan-icon {
  width: 60px; height: 60px; border-radius: 50%;
  display: flex; justify-content: center; align-items: center; margin-bottom: 15px; transition: 0.3s;
}
.icon-blue { background-color: #e6f2ff; }
.icon-orange { background-color: #fff0e6; }

.ajuan-option h4 { font-size: 15px; color: #222; margin: 0; font-weight: 600; }

.smooth-modal-enter-active { transition: opacity 0.4s ease, backdrop-filter 0.4s ease; }
.smooth-modal-leave-active { transition: opacity 0.3s ease, backdrop-filter 0.3s ease; }
.smooth-modal-enter-from, .smooth-modal-leave-to { opacity: 0; backdrop-filter: blur(0px); }

.smooth-modal-enter-active .modal-card { transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.4s ease; }
.smooth-modal-leave-active .modal-card { transition: transform 0.3s ease, opacity 0.3s ease; }
.smooth-modal-enter-from .modal-card, .smooth-modal-leave-to .modal-card { transform: scale(0.85) translateY(20px); opacity: 0; }

/* TEMA DARK MODE KHUSUS FILE INI */
.dark-mode .status-card { background-color: #1e1e1e !important; border-color: #333 !important; }
.dark-mode .card-title { color: #bbb !important; }
.dark-mode .card-count { color: #e0e0e0 !important; }
.dark-mode .bg-blue-light { background-color: rgba(33, 150, 243, 0.15) !important; }
.dark-mode .bg-green-light { background-color: rgba(40, 167, 69, 0.15) !important; }
.dark-mode .bg-yellow-light { background-color: rgba(211, 158, 0, 0.15) !important; }

.dark-mode .page-title { color: #e0e0e0 !important; }
.dark-mode .btn-outline { background: transparent !important; border-color: #555 !important; color: #e0e0e0 !important; }
.dark-mode .btn-outline:hover { background: #2c2c2c !important; }
.dark-mode .active-filter-banner { background-color: rgba(13, 110, 253, 0.1) !important; border-color: #333 !important; }

.dark-mode .filter-action-bar { background-color: #1e1e1e !important; border-color: #333 !important; }
.dark-mode .filter-label { color: #bbb !important; }
.dark-mode .input-control { background-color: #2c2c2c !important; color: #e0e0e0 !important; border-color: #444 !important; }

.dark-mode .multiselect-options { background: #1e1e1e !important; border-color: #333 !important; }
.dark-mode .option-item:hover { background: #2c2c2c !important; }
.dark-mode .option-text { color: #e0e0e0 !important; }
.dark-mode .fw-bold { color: #fff !important; }
.dark-mode .options-divider { background: #333 !important; }

.dark-mode .table-container { background-color: #1e1e1e !important; border-color: #333 !important; }
.dark-mode th { background-color: #2c2c2c !important; color: #aaa !important; border-bottom-color: #444 !important; }
.dark-mode td { border-bottom-color: #333 !important; color: #e0e0e0 !important; }
.dark-mode .sortable:hover { background-color: #383838 !important; }
.dark-mode .sort-icon { color: #666 !important; }
.dark-mode .active-sort { color: #ff8a65 !important; }

.dark-mode .action-lihat-btn { color: #bbb !important; }
.dark-mode .action-lihat-btn:hover { color: #63a4ff !important; }

.dark-mode .pagination-container { background-color: #1e1e1e !important; border-color: #333 !important; color: #bbb !important; }
.dark-mode .pagination-controls select { background-color: #2c2c2c !important; color: #e0e0e0 !important; border-color: #444 !important; }
.dark-mode .page-btn { background-color: #2c2c2c !important; color: #e0e0e0 !important; border-color: #444 !important; }
.dark-mode .page-btn:hover:not(:disabled) { background-color: #383838 !important; }
.dark-mode .page-btn.active-page { background-color: #0d6efd !important; color: #fff !important; border-color: #0d6efd !important; }

.dark-mode .bg-abu { background-color: #333 !important; color: #aaa !important; }
.dark-mode .bg-biru-muda { background-color: rgba(13, 110, 253, 0.2) !important; color: #63a4ff !important; }
.dark-mode .bg-hijau-muda { background-color: rgba(25, 135, 84, 0.2) !important; color: #75b798 !important; }
.dark-mode .bg-merah-muda { background-color: rgba(220, 53, 69, 0.2) !important; color: #ea868f !important; }

.dark-mode .modal-card { background-color: #1e1e1e !important; border: 1px solid #333; }
.dark-mode .modal-title { color: #e0e0e0 !important; }
.dark-mode .modal-subtitle { color: #aaa !important; }
.dark-mode .modal-close:hover { background-color: #333 !important; color: #fff !important; }
.dark-mode .ajuan-option { border-color: #444 !important; }
.dark-mode .ajuan-option h4 { color: #e0e0e0 !important; }
.dark-mode .ajuan-option:hover { border-color: #ff8a65 !important; background-color: #2c2c2c !important; box-shadow: 0 8px 15px rgba(0,0,0,0.5) !important; }
.dark-mode .icon-blue { background-color: rgba(33, 150, 243, 0.15) !important; }
.dark-mode .icon-orange { background-color: rgba(255, 102, 0, 0.15) !important; }

@media (max-width: 768px) {
  .header-action-row { flex-direction: column; align-items: flex-start; gap: 15px; }
  .pagination-container { flex-direction: column; gap: 10px; align-items: stretch; text-align: center; }
  .pagination-controls { justify-content: center; }
  .ajuan-grid { grid-template-columns: 1fr; }
}
</style>