          <aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu bg-menu-theme flex-grow-0">
            <div class="container-xxl d-flex h-100">
              <ul class="menu-inner">
                <!-- Dashboards -->
                <li class="menu-item <?= ($title=='dashboard') ? 'active' : '' ?>">
                  <a href="<?php echo site_url('/') ?>" class="menu-link ">
                    <i class="menu-icon tf-icons bx bx-home-circle"></i>
                    <div data-i18n="Dashboards"> Dashboards</div>
                  </a>
                </li>
                <!-- SiPrestasi -->
                <li class="menu-item  <?= ($title=='SiPrestasi') ? 'active' : '' ?>">
                  <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="fa-solid fa-trophy"></i>
                    <div data-i18n="Prestasi"> Prestasi</div>
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item">
                      <a href="<?php echo site_url('SiPrestasi/siprestasi_stats') ?>" class="menu-link">
                        <i class='menu-icon tf-icons bx bx-bar-chart-alt-2'></i>
                        <div data-i18n="Statistik"> Statistik</div>
                      </a>
                    </li>
                    <li class="menu-item">
                      <a href="<?php echo site_url('SiPrestasi/siprestasi_list') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-detail"></i>
                        <div data-i18n="Data List"> Data List</div>
                      </a>
                    </li>
                  </ul>
                </li>
                <!-- SiRajin -->
                <li class="menu-item <?= ($title=='SiRajin') ? 'active' : '' ?>">
                  <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="fa-solid fa-building-ngo"></i>
                    <div data-i18n="Ormawa"> Ormawa</div>
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item">
                      <a href="<?php echo site_url('SiRajin/') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                        <div data-i18n="Statistik"> Statistik</div>
                      </a>
                    </li>
                    <li class="menu-item">
                      <a href="<?php echo site_url('SiRajin/sirajin_list') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-menu"></i>
                        <div data-i18n="Data Ormawa"> Data Ormawa</div>
                      </a>
                    </li>
                    <li class="menu-item">
                      <a href="<?php echo site_url('SiRajin/sirajin_kalender') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-calendar"></i>
                        <div data-i18n="Kalender Kegiatan"> Kalender Kegiatan</div>
                      </a>
                    </li>
                  </ul>
                </li>

                <!-- SiBima -->
                <li class="menu-item <?= ($title=='SiBima') ? 'active' : '' ?>">
                  <a href="<?php echo site_url('Beasiswa/')?>" class="menu-link">
                    <i class="menu icon fa-solid fa-people-carry-box"></i>
                    <div data-i18n="Beasiswa"> Beasiswa</div>
                  </a>
                </li>

                <!-- BimKonseling -->
                <li class="menu-item <?= ($title=='Bimbingan Konseling') ? 'active' : '' ?>">
                  <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-book"></i>
                    <div data-i18n="BK"> BK</div>
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item">
                      <a href="<?php echo site_url('BimKon/') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                        <div data-i18n="Statistik"> Statistik</div>
                      </a>
                    </li>
                    <li class="menu-item">
                      <a href="<?php echo site_url('BimKon/bk/'.date('Y')) ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-book-content"></i>
                        <div data-i18n="Data Konseling"> Data Konseling</div>
                      </a>
                    </li>
                    <li class="menu-item">
                      <a href="<?php echo site_url('BimKon/pisikolog')?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-user-circle"></i>
                        <div data-i18n="Data Pisikolog"> Data Pisikolog</div>
                      </a>
                    </li>
                    <li class="menu-item">
                      <a href="<?php echo site_url('BimKon/bk_kalender') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-calendar"></i>
                        <div data-i18n="Jadwal Konseling"> Jadwal Konseling</div>
                      </a>
                    </li>
                  </ul>
                </li>
                <!-- SiPandai -->
                <li class="menu-item <?= ($title=='SiPandai') ? 'active' : '' ?>">
                  <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-sack-dollar"></i>
                    <div data-i18n="BanSos"> BanSos</div>
                  </a>
                  <ul class="menu-sub">
                    <!-- Data Statistik -->
                    <li class="menu-item">
                      <a href="<?php echo site_url('Bansos/') ?>" class="menu-link">
                        <i class='menu-icon tf-icons bx bx-bar-chart-alt-2'></i>
                        <div data-i18n="Data Statistik"> Data Statistik</div>
                      </a>
                    </li>
                    <!-- Data List -->
                    <li class="menu-item">
                      <a href="<?php echo site_url('Bansos/data_list') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-box"></i>
                        <div data-i18n="Data List"> Data List</div>
                      </a>
                    </li>
                  </ul>
                </li>

                <!-- SiWira -->
                <li class="menu-item  <?= ($title=='SiWira') ? 'active' : '' ?>">
                  <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon fa-solid fa-tree-city"></i>
                    <div data-i18n="Kewirausahaan"> Kewirausahaan</div>
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item">
                      <a href="<?php echo site_url('Wirausaha/') ?>" class="menu-link">
                        <i class='menu-icon tf-icons bx bx-bar-chart-alt-2'></i>
                        <div data-i18n="Statistik"> Statistik</div>
                      </a>
                    </li>
                    <li class="menu-item">
                      <a href="<?php echo site_url('Wirausaha/data_list') ?>" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-detail"></i>
                        <div data-i18n="Data List"> Data List</div>
                      </a>
                    </li>
                  </ul>
                </li>

                <!-- Mahasiswa -->
                <li class="menu-item  <?= ($title=='Data Mahasiswa') ? 'active' : ''?>">
                  <a href="<?php echo site_url('Mahasiswa') ?>" class="menu-link">
                    <i class="menu-icon fa-solid fa-users-line"></i>
                    <div data-i18n="Data Mahasiswa"> Data Mahasiswa</div>
                  </a>
                </li>

                <!-- Karir ITB -->
                <li class="menu-item  <?= ($title=='Karir ITB') ? 'active' : '' ?>">
                  <a href="javascript:void(0)" class="menu-link menu-toggle">
                   <i class="menu-icon fa-sharp fa-solid fa-briefcase"></i>
                   <div data-i18n="Karir ITB"> Karir ITB</div>
                 </a>
                 <ul class="menu-sub">
                  <!-- Statistik -->
                  <li class="menu-item">
                    <a href="<?php echo site_url('KarirITB/') ?>" class="menu-link">
                      <i class='menu-icon tf-icons bx bx-bar-chart-alt'></i>
                      <div data-i18n="Statistik"> Statistik</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="<?php echo site_url('KarirITB/jobseeker') ?>" class="menu-link">
                      <i class="menu-icon tf-icons bx bx-user-circle"></i>
                      <div data-i18n="List Jobseeker"> List Jobseeker</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="<?php echo site_url('KarirITB/employer') ?>" class="menu-link">
                      <i class='menu-icon tf-icons bx bx-buildings'></i>
                      <div data-i18n="List Employer"> List Employer</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="<?php echo site_url('KarirITB/vacancy') ?>" class="menu-link">
                      <i class='menu-icon tf-icons bx bx-chalkboard'></i>
                      <div data-i18n="List Vacancy"> List Vacancy</div>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- Tiket -->
              <li class="menu-item <?= ($title=='Tiket') ? 'active' : '' ?>">
                <a href="<?php echo site_url('Tiket/')?>" class="menu-link">
                  <i class="menu-icon fa-sharp fa-solid fa-ticket"></i>
                  <div data-i18n="Tiket"> Tiket &nbsp;</div>
                </a>
              </li>
              <!-- Other -->
                <!-- <li class="menu-item ">
                  <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class='menu-icon bx bx-dots-horizontal-rounded'></i>
                    <div data-i18n="Other">Other</div>
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item">
                      <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-chart"></i>
                        <div data-i18n="DirDik">DirDik</div>
                      </a>
                      <ul class="menu-sub">
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-alt"></i>
                            <div data-i18n="Statistik">Statistik</div>
                          </a>
                        </li>
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-detail"></i>
                            <div data-i18n="Data List">Data List</div>
                          </a>
                        </li>
                      </ul>
                    </li>
                    <li class="menu-item">
                      <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-chart"></i>
                        <div data-i18n="Kemitraan">Kemitraan</div>
                      </a>
                      <ul class="menu-sub">
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-alt"></i>
                            <div data-i18n="Statistik">Statistik</div>
                          </a>
                        </li>
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-detail"></i>
                            <div data-i18n="Data List">Data List</div>
                          </a>
                        </li>
                      </ul>
                    </li>
                    <li class="menu-item">
                      <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-chart"></i>
                        <div data-i18n="Hak Cipta">Hak Cipta</div>
                      </a>
                      <ul class="menu-sub">
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-alt"></i>
                            <div data-i18n="Statistik">Statistik</div>
                          </a>
                        </li>
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-detail"></i>
                            <div data-i18n="Data List">Data List</div>
                          </a>
                        </li>
                      </ul>
                    </li>
                    <li class="menu-item">
                      <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-chart"></i>
                        <div data-i18n="LPPM">LPPM</div>
                      </a>
                      <ul class="menu-sub">
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-alt"></i>
                            <div data-i18n="Statistik">Statistik</div>
                          </a>
                        </li>
                        <li class="menu-item">
                          <a href="#" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-detail"></i>
                            <div data-i18n="Data List">Data List</div>
                          </a>
                        </li>
                      </ul>
                    </li>      
                  </ul>
                </li> -->
              </ul>
            </div>
          </aside>
