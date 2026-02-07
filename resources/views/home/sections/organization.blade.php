<section class="organization-section py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Struktur Organisasi</h2>
            <p>Mengenal jajaran pengurus dan struktur organisasi SMK 5 Padang</p>
        </div>
        
        <div class="org-chart-container">
            <div class="org-chart">
                <!-- Kepala Sekolah -->
                <div class="org-level level-1">
                    <div class="org-box org-box-primary">
                        <div class="org-content">
                            <h5>Kepala Sekolah</h5>
                            <p>Dr. Ahmad Zulkarnain, M.Pd</p>
                        </div>
                    </div>
                </div>
                
                <!-- Level 2 - Wakil dan Komite -->
                <div class="org-level level-2">
                    <div class="org-box org-box-secondary">
                        <div class="org-content">
                            <h5>Komite Sekolah</h5>
                            <p>H. Sulaiman Rasyid</p>
                        </div>
                    </div>
                    
                    <div class="org-box org-box-secondary">
                        <div class="org-content">
                            <h5>Wakil Kepala Sekolah</h5>
                            <p>Dra. Mariani, M.Pd</p>
                        </div>
                    </div>
                    
                    <div class="org-box org-box-secondary">
                        <div class="org-content">
                            <h5>Kepala Tata Usaha</h5>
                            <p>Amrullah, S.E</p>
                        </div>
                    </div>
                </div>
                
                <!-- Level 3 - Wakasek Bidang -->
                <div class="org-level level-3">
                    <div class="org-box">
                        <div class="org-content">
                            <h5>Wakasek Kurikulum</h5>
                            <p>M. Yasir, M.Pd</p>
                        </div>
                    </div>
                    
                    <div class="org-box">
                        <div class="org-content">
                            <h5>Wakasek Kesiswaan</h5>
                            <p>Rahmawati, S.Pd</p>
                        </div>
                    </div>
                    
                    <div class="org-box">
                        <div class="org-content">
                            <h5>Wakasek Sarana</h5>
                            <p>Irfan Syahputra, S.T</p>
                        </div>
                    </div>
                    
                    <div class="org-box">
                        <div class="org-content">
                            <h5>Wakasek Humas</h5>
                            <p>Drs. Fikri Hakim</p>
                        </div>
                    </div>
                </div>
                
                <!-- Level 4 - Ketua Program -->
                <div class="org-level level-4">
                    <div class="org-box org-box-accent">
                        <div class="org-content">
                            <h5>Ketua Program TKJ</h5>
                            <p>Drs. Budi Santoso</p>
                        </div>
                    </div>
                    
                    <div class="org-box org-box-accent">
                        <div class="org-content">
                            <h5>Ketua Program AKL</h5>
                            <p>Sri Wahyuni, S.Pd</p>
                        </div>
                    </div>
                    
                    <div class="org-box org-box-accent">
                        <div class="org-content">
                            <h5>Ketua Program TKRO</h5>
                            <p>Rahmat Hidayat, S.T</p>
                        </div>
                    </div>
                    
                    <div class="org-box org-box-accent">
                        <div class="org-content">
                            <h5>Ketua Program MM</h5>
                            <p>Nurul Hidayah, M.Pd</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .org-chart-container {
        overflow-x: auto;
        padding: 20px 0;
    }
    
    .org-chart {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 800px;
        margin: 0 auto;
        position: relative;
    }
    
    .org-level {
        display: flex;
        justify-content: center;
        width: 100%;
        margin-bottom: 30px;
        position: relative;
    }
    
    .org-level:not(:last-child)::after {
        content: '';
        position: absolute;
        width: 2px;
        height: 30px;
        background-color: #ccc;
        bottom: -30px;
        left: 50%;
        transform: translateX(-50%);
    }
    
    .level-1 {
        margin-bottom: 40px;
    }
    
    .level-2, .level-3, .level-4 {
        position: relative;
        gap: 20px;
    }
    
    .level-2::before, .level-3::before, .level-4::before {
        content: '';
        position: absolute;
        height: 2px;
        background-color: #ccc;
        top: -15px;
        left: 50px;
        right: 50px;
    }
    
    .org-box {
        background-color: white;
        border-radius: 8px;
        box-shadow: var(--shadow-sm);
        padding: 15px;
        transition: var(--transition);
        text-align: center;
        width: 200px;
        margin: 0 10px;
        border-top: 4px solid var(--primary);
    }
    
    .org-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
    }
    
    .org-box-primary {
        border-color: var(--primary);
        background-color: rgba(0, 64, 128, 0.05);
    }
    
    .org-box-secondary {
        border-color: var(--secondary);
        background-color: rgba(255, 107, 53, 0.05);
    }
    
    .org-box-accent {
        border-color: var(--accent);
        background-color: rgba(46, 204, 113, 0.05);
    }
    
    .org-content h5 {
        font-size: 0.95rem;
        margin-bottom: 5px;
        color: var(--primary-dark);
        font-weight: 600;
    }
    
    .org-content p {
        font-size: 0.85rem;
        margin-bottom: 0;
    }
    
    @media (max-width: 992px) {
        .org-chart {
            min-width: 700px;
        }
        
        .org-box {
            width: 150px;
        }
    }
</style>