<?php
$server_name = 'INT-APPS';
$today = date('Y-m-d H:i:s');
$jobs = [
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00001\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00001\\Identitas-Surat Keterangan Kematian",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00002\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00002\\Identitas-surat keterangan melapor kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00005\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00005\\Identitas-surat keterangan melapor kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00006\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00006\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00007\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00007\\Identitas - Surat Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Copy - Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Identitas-surat kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Identitas-Surat Bukti Perekaman KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00010\\Copy - Surat Laporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00010\\Identitas - Surat Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            // INI DIUBAH
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00010\\Identitas-npwp.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00010\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            // INI DIUBAH
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00011\\Identitas-.bak",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00011\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00012\\Copy - Surat Keterangan Melapora Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00012\\Identitas-surat keterangan melapor kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00012\\Copy - Surat Pernyataan Meninggal Dunia.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00012\\Identitas-surat pernyataan meninggal dunia.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            // INI YG UPDATE 1
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00017\\AJB 44 (31 Juli 1996).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00017\\Bukti-AJB-Robi.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00017\\AJB no. 14 (14 Februari 2004).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00017\\Bukti-AJB-Rodiyah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00017\\Bukti-AJB-PT BNP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00017\\Bukti-AJB-PT BNP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP01.00019\\Original - Surat Kuasa.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP01.00019\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP01.00038\\Original - SPH 679m2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP01.00038\\Bukti-Pengikatan Pelepasan Hak(1).pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            // INI UPDATE
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP02.00015\\Original - SPH 47m2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP02.00015\\Bukti-Pengikatan Pelepasan Hak Tanah 47m2.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00107\\Copy - Form KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00107\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00108\\Copy - Tanda Anggota ABRI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00108\\Identitas-Tanda Anggota ABRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00139\\Original - Akta Jual Beli (2).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00139\\Bukti-AJB-Bambang Hamdani (1).pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00144\\Original - AJB 4.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00144\\Bukti-AJB-Martini(1).pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00150\\Original - AJB No.357 .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00150\\Bukti-AJB-Sanudin.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00193\\Bukti-AJB-Payung Layuk Allo.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00193\\Bukti-AJB-Emalia Tamsir.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00193\\Original - AJB Ke-2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00193\\Bukti-AJB-Payung Layuk Allo.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00242\\Original - AJB Ke-2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00242\\Bukti-AJB- Simon Joseph Wirawan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG01.00003\\Identitas-.bak",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG01.00003\\Identitas-surat penyebab kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
        
            
            // INI DIUBAH
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG07.00479\\SHGB-28.07.000017429.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG07.00479\\SHGB-979.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            // INI DIUBAH

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00004\\Copy - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00004\\Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00009\\Copy - Passport.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00009\\Identitas-Passport.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00009\\Copy - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00009\\Identitas-Surat Keterangan Penyebab Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00015\\Original - Surat Pengantar Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00015\\Bukti-Surat Pengantar Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00016\\Copy - Surat Laporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00016\\Identitas-Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            // INI YG UPDATE 4
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00017\\Bukti Pembayaran-bukti pembayaran listrik  air.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00017\\Bukti Pembayaran-bukti pembayaran listrik air.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00017\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00017\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00001\\Copy - Surat Keterangan Pelaporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00001\\Identitas-Keterangan Pelaporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00001\\Copy - Surat Laporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00001\\Identitas-Keterangan Pelaporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Copy - Formulir Pelaporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Identitas-Formulir Pelaporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Copy - Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Copy - Surat Keterangan Pelaporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Bukti-Surat Keterangan Pelaporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Copy- Surat Laporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00004\\Identitas-Surat Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00007\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00007\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00007\\Copy - Surat Laporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MI01.00007\\Identitas-Surat Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00004\\Original - Surat Pernyataan Menjual.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00004\\Bukti - Surat Pernyataan Menjual.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00007\\Original - Surat keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00007\\Identitas-Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00011\\Copy - Surat Laporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00011\\Identitas-Surat Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00023\\Copy - Form KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00023\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00036\\Copy - Paspor.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.MW01.00036\\Identitas-Paspor.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00016\\Original - Surat Keterangan KTP Semetara.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00016\\Identitas-Keterangan KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00029\\Original - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00029\\Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00050\\Original - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00050\\Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00051\\Original - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00051\\Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00096\\Original - Surat Keterangan KTP Sementara.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00096\\Identitas-Surat Keterangan KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00097\\Original - Surat Keterangan KTP Sementara.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00097\\Identitas-Surat Keterangan KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00106\\Original - Surat Keterangan KTP Sementara.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00106\\Identitas-Surat Keterangan KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00132\\Original - Girik 595.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00132\\Dasar-Kepemilikan-Girik 595.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00143\\Original - Girik 137.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00143\\Girik 137.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00171\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00171\\Identitas-KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00171\\Original - Surat Ket Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00171\\Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00172\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00172\\Identitas-Surat Keterangan Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00172\\Original - Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00172\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00233\\Original - Akta Jual Beli Ke-2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00233\\Bukti-AJB-Juhariah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00268\\Original - Akta Jual Beli.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00268\\Bukti-AJB-Sanudin.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00301\\Bukti-Keterangan Terima Luas (1).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00301\\Bukti-Surat Pernyataan Terima Luas.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00307\\Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00307\\Bukti-Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00327\\Original - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00327\\Bukti-Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00331\\Original - Surat KTP Sementara.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00331\\Identitas-Surat KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00334\\Original - Surat KTP Sementara.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00334\\Identitas-Surat KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00335\\Original - Surat KTP Sementara.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00335\\Identitas-Surat KTP Sementara.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00338\\Copy - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00338\\Identitas- Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00338\\Original - Akta Jual Beli Ke-2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00338\\Bukti-AJB-Madi.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00339\\Original - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00339\\Identitas-Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00346\\Original - Surat kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00346\\ Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00363\\Copy of Surat Keterangan Meninggal.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00363\\Surat Keterangan Meninggal.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00476\\Original - Akta Jual Beli.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00476\\Bukti-AJB-Sutarji.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00478\\Original - Akta Jual Beli 2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00478\\Bukti-AJB-Suci.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.00671\\SHMSRS-671.00671",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.00671\\SHMSRS-671.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01348\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01348\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01348\\Original - Surat Keterangan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01348\\Identitas-Surat Keterangan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01369\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01369\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01369\\Copy of Surat Bukti Kewarganegaraan RI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01369\\Identitas-Surat Identitas-Bukti Kewarganegaraan RI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01369\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01369\\Identitas-Akta Kutipan Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01370\\Copy of Surat Bukti Kewarganegaraan RI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01370\\Identitas-Surat Identitas-Bukti Kewarganegaraan RI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Bukti-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Bukti-Gambar Ukur.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Original - Akta Jual Beli.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01377\\Bukti-AJB-Muhidi(1).pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01379\\Copy of Akta Kelahiran.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01379\\Identitas-Akta Kelahiran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01379\\Copy of Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01379\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01380\\Copy of Surat Bukti Kewarganegaraan RI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01380\\Identitas-Surat Identitas-Bukti Kewarganegaraan RI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01381\\Copy of Akta Kelahiran.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01381\\Identitas-Akta Kelahiran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01384\\Copy of Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01384\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            // INI YG UPDATE 5
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01386\\Original - Akta Jual Beli.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01386\\Bukti-AJB-Inda Daya.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01388\\Copy of Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01388\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01390\\Copy of Bukti Kewarganegaraan RI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01390\\Identitas-Bukti Kewarganegaraan RI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01398\\Copy of Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01398\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Copy of Akta Kelahiran.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Identitas-Akta Kelahiran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Copy of Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01401\\Identitas-Surat Kawin.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01403\\Copy - Bukti Kewarganegaraan RI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01403\\Identitas-Bukti Kewarganegaraan RI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01403\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01403\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01403\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01403\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01404\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01404\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01404\\Copy of Surat Keterangan Berkewarganegaraan Indonesia.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01404\\Identitas-Surat Keterangan Berkewarganegaraan Indonesia.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01407\\Copy - Passport.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01407\\Identitas-Passport.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01414\\Copy - Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01414\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01420\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01420\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01420\\Copy of SBKRI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01420\\Identitas-SBKRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Copy of Akta Kelahiran.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Identitas-Akta Kelahiran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Copy of SBKRI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Identitas-SBKRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01429\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01429\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01430\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01430\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01436\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01436\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01440\\Copy of Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01440\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01441\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01441\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01445\\Copy of SBKRI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01445\\Identitas-SBKRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01459\\Copy of Akta Kelahiran.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01459\\Identitas-Akta Kelahiran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01459\\Copy of Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01459\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01478\\Copy of SBKRI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01478\\Identitas-SBKRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01479\\Copy of SBKRI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01479\\Identitas-SBKRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Copy of SBKRI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Identitas-SBKRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Copy of Surat Keterangan WNI.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Surat Keterangan WNI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Copy of Surat Pernyataan Penggantian Nama.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01480\\Surat Pernyataan Penggantian Nama.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01485\\Copy - Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01485\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01490\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01490\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01491\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01491\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01509\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01509\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01512\\Copy - Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01512\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01513\\Copy- Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01513\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01518\\Copy - Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01518\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01518\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01518\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01526\\Copy of NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01526\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00003\\Copy - Surat Laporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00003\\Identitas-Surat Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00013\\Copy - Surat Keterangan Pelaporan Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00013\\Bukti-Surat Keterangan Pelaporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00013\\Copy - Surat Keterangan Penyebab Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00013\\Bukti-Surat Keterangan Penyebab Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00030\\Copy - Surat Kawin.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00030\\Identitas-Surat Kawin.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00040\\Copy - AJB.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00040\\Bukti-AJB-Tajuwid(1).pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00044\\Copy - Surat Kematian.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00044\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00049\\Copy - Akta Perjanjian Kawin.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00049\\Bukti-Bukti-Akta Perjanjian Kawin.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00049\\Copy - NPWP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00049\\Identitas-NPWP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00052\\Copy - Akta Pernikahan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00052\\Identitas - Akta Pernikahan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00078\\Copy - Akta Nikah.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00078\\Identitas-Akta Nikah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00086\\Copy - Daftar Permohonan KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00086\\Identitas- Daftar Permohonan KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00086\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00086\\Identitas-Akta Kelahiran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00098\\Copy of Akta Nikah.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00098\\Identitas- Nikah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00098\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00098\\Identitas-Daftar Permohonan KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00099\\Copy of Akta Perkawinan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00099\\Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00099\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00099\\Identitas-SKBRI.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00116\\Copy of Surat Bukti Kewarganegaraan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00116\\Identitas-Surat Bukti Kewarganegaran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00116\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00116\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00122\\Copy of Surat Nikah.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00122\\Indentitas-Surat Nikah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00122\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00122\\Identitas-Surat Laporan Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00129\\Copy of SIM.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00129\\Indentitas-SIM.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00129\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00129\\Identitas-Akta Pernikahan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00135\\Copy of Surat Imigrasi.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00135\\Identitas-Surat Imigrasi.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00135\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00135\\Identitas-Akta Perkawinan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00974\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00974\\Identitas-Duplikat Kutipan Akta Nikah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00018\\Original - Surat Pelepasan Hak 2,389.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00018\\Bukti-Pengikatan Pelepasan Hak Tanah (1).pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00464\\Original - Surat Pernyataan Pembayaran Lunas.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00464\\Bukti-Surat Pernyataan Pembayaran Lunas.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00465\\Original - Surat Pernyataan Pembayaran Lunas.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00465\\Bukti- Surat Pernyataan Pembayaran Lunas.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00466\\Original - Surat Pernyataan Pembayaran Lunas.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00466\\Bukti- Surat Pernyataan Pembayaran Lunas.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00467\\Original - Surat Pernyataan Pembayaran Lunas.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00467\\Bukti- Surat Pernyataan Pembayaran Lunas.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00481\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00481\\Identitas-Surat Kematian.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00707\\Bukti-Surat Keterangan .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00707\\Bukti-Surat Keterangan  .pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00760\\Bukti-Surat Keterangan .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00760\\Bukti-Surat Keterangan   .pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01471\\Original of Formulir.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01471\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01566\\Original - Form KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01566\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01567\\Copy - Form KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01567\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01568\\Copy - Form KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01568\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01569\\Copy - Form KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01569\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01817\\Original - Form KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01817\\Identitas-Form KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00007\\Copy - Surat Keterangan Kelahiran.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00007\\Bukti-Surat Keterangan Kelahiran.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            
            // INI UPDATE
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00038\\Checklist.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00038\\Bukti-Checklist.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00039\\Original - Kwitansi DP 460m2.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00039\\Bukti Pembayaran-Kwitansi DP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-Foto Kegiatan.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-Checklist.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Copy - Surat Pengakuan Nominee.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-pengakuan nominee.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Original - Peta Kasar Batas Tanah.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-peta kasar batas tanah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Original - Surat Keterangan Ahli Waris.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-Surat Keterangan Ahli Waris.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Original - Surat Kuasa Beli.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-Surat Kuasa Beli.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Original - Surat Pernyataan Ahli Waris.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-Surat Pernyataan Ahli Waris.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Original - Surat Pernyataan Kuning Suria.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.XXX1.00042\\Bukti-Surat Pernyataan Kuning Suria.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            // BARU
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00472\\Bukti-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00472\\Bukti-Surat Perintah Setor.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02213\\Identitas-Tanda Bukti Pembuatan KTP.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02213\\Identitas-Tanda Pembuatan KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02092\\PBB-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02092\\PBB 1995.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02072\\PBB-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02072\\PBB 2010.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01278\\PBB-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01278\\PBB 2010.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01273\\Bukti-Pengikatan Pelepasan Hak Tanah (1).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01273\\Bukti-Pengikatan Pelepasan Hak Tanah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01261\\PBB-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01261\\PBB-2010.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01261\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01261\\Identitas-Tanda Pembuatan KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01252\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01252\\Identitas-Form Pembuatan KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01251\\Identitas-.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01251\\Identitas-Form Pembuatan KTP.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01248\\Bukti-Pengikatan Pelepasan Hak Tanah (1).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01248\\Bukti-Pengikatan Pelepasan Hak Tanah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01248\\Bukti-AJB-- (1).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01248\\Bukti-AJB-.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01239\\Bukti-AJB-- (1).pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01239\\Bukti-AJB-.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01011\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01011\\Identitas-KTP Pemilik-Hasan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01011\\Identitas-KK Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01011\\Identitas-KK Pemilik-Hasan.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            // [
            // 'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01011\\Leter C-NULL.pdf",
            // 'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01011\\Leter C-0.pdf",
            // 'modified_at' => $today, // format: Y-m-d H:i:s
            // ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01544\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01544\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01543\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01543\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01542\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01542\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01541\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01541\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01540\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01540\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01539\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01539\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01538\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01538\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01537\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01537\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01536\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01536\\Identitas-KTP Pemilik-Joko Buntar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00002\\PBB-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00002\\PBB-2010.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG01.00034\\Identitas-KK Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG01.00034\\Identitas-KK Pemilik-Sadimun.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00060\\Identitas-KTP Pemilik-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.ID01.00060\\Identitas-KTP Pemilik-Djunaenah.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP02.00021\\Bukti-AJB-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.GP02.00021\\Bukti-AJB-Yusnimar.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.00999\\Leter C-NULL.pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.00999\\Leter C-0.pdf",
            'modified_at' => $today, // format: Y-m-d H:i:s
            ],
            // BARU

            // BEDA SPASI
            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00004\\Bukti-Surat Pernyataan    .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00004\\Bukti-Surat Pernyataan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00006\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00006\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Bukti-surat  pengoperan rumah dan tanah .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.BP01.00009\\Bukti-surat pengoperan rumah dan tanah.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG07.00508\\SHGB-09.02.000035225.0 .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.IG07.00508\\SHGB-09.02.000035225.0.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00012\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00012\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00015\\Bukti-surat  kehilangan barang .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.KB01.00015\\Bukti-surat kehilangan barang.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00094\\Bukti-AJB-Ipin   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00094\\Bukti-AJB-Ipin.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00099\\Bukti-Surat Pernyataan Batas Tanah   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00099\\Bukti-Surat Pernyataan Batas Tanah.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00115\\Identitas-KK Pemilik-Sakam   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00115\\Identitas-KK Pemilik-Sakam.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00163\\Identitas-KK Pemilik-Obeh  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00163\\Identitas-KK Pemilik-Obeh.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00206\\Identitas-KK Pemilik-H. Amba   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00206\\Identitas-KK Pemilik-H. Amba.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00230\\Bukti-AJB-Yanto   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00230\\Bukti-AJB-Yanto.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00453\\Identitas-KK Pemilik-Iyong   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00453\\Identitas-KK Pemilik-Iyong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00468\\Identitas-KK Pemilik-H. Halimi    .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00468\\Identitas-KK Pemilik-H. Halimi.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00479\\Bukti-AJB-Dulasan    .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PL01.00479\\Bukti-AJB-Dulasan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01419\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01419\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Bukti-Tanda Terima   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01428\\Bukti-Tanda Terima.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01432\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01432\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01433\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.PP02.01433\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00004\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00004\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00007\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.RM01.00007\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01075\\Bukti-Surat Keterangan    .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01075\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01081\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01081\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01310\\Identitas-KTP Pemilik-Sata   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01310\\Identitas-KTP Pemilik-Sata.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01339\\Identitas-KK Pemilik-Anim  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01339\\Identitas-KK Pemilik-Anim.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01369\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01369\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01369\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01369\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01371\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01371\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01371\\Bukti-Makam Keluarga Saryata  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01371\\Bukti-Makam Keluarga Saryata.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01371\\Bukti- Pernyataan Persetujuan Pihak Penjual  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01371\\Bukti- Pernyataan Persetujuan Pihak Penjual.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01373\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01373\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01374\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01374\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01374\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01374\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01375\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01375\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01375\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01375\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01376\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01376\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01377\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01378\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01378\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01379\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01379\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01380\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01380\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01380\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01380\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01380\\Bukti-Surat Pernyataan Hadir  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01380\\Bukti-Surat Pernyataan Hadir.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01381\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01381\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01381\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01381\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01382\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01382\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01382\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01382\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01383\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01383\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti-Surat Pernyataan Hadir  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti-Surat Pernyataan Hadir.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01384\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01385\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01385\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01385\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01385\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01386\\Bukti-Surat Pernyataan Jual Beli Tanah  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01386\\Bukti-Surat Pernyataan Jual Beli Tanah.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01386\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01386\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01386\\Bukti-Surat Tanda Pembayaran PBB  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01386\\Bukti-Surat Tanda Pembayaran PBB.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01387\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01387\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01387\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01387\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01387\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01387\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01388\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01388\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01388\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01388\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01388\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01388\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01389\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01389\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01389\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01389\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01391\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01391\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01391\\Bukti-Surat Pernyataan Ahli Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01391\\Bukti-Surat Pernyataan Ahli Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01392\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01392\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01392\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01392\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01392\\Bukti-Surat Pernyataan Hadir  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01392\\Bukti-Surat Pernyataan Hadir.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01393\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01393\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti-Persyaratan Pemindahan Hak Tanah  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti-Persyaratan Pemindahan Hak Tanah.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01394\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01395\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01395\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01395\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01395\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01396\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01396\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01396\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01396\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01397\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01397\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01397\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01397\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01399\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01399\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01399\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01399\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01400\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01400\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01401\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01401\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01401\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01401\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Pendaftaran Tanah  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Pendaftaran Tanah.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti- Dijual Mutlak Barang  Tak Bergerak  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti- Dijual Mutlak BarangTak Bergerak.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Data Penggunaan Mobil  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Data Penggunaan Mobil.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Surat Pengantar  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Surat Pengantar.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Surat Pernyataan Hadir  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01402\\Bukti-Surat Pernyataan Hadir.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01403\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01403\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01403\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01403\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01404\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01404\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01405\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01405\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01405\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01405\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01406\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01406\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01406\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01406\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01407\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01407\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti-Surat Jual Beli Mutlak Barang yang tidak Bergerak  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti-Surat Jual Beli Mutlak Barang yang tidak Bergerak.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti-Surat  Ketetapan IPEDA  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti-SuratKetetapan IPEDA.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01408\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01409\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01409\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01410\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01410\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01411\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01411\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01412\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01412\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01412\\Bukti-Surat Tanda Pembayaran PBB  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01412\\Bukti-Surat Tanda Pembayaran PBB.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01413\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01413\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01413\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01413\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01414\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01414\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01415\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01415\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01416\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01416\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01416\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01416\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01417\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01417\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01417\\Identitas-KTP Pemilik-Atang .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01417\\Identitas-KTP Pemilik-Atang.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01419\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01419\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01420\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01420\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01421\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01421\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01421\\Bukti-keterangan SPPT Tidak Terbit  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01421\\Bukti-keterangan SPPT Tidak Terbit.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01422\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01422\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01422\\Identitas-KTP Pemilik-H.Abdul Kabir .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01422\\Identitas-KTP Pemilik-H.Abdul Kabir.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01424\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01424\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01424\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01424\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01426\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01426\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01427\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01427\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01427\\Bukti-Surat Keterangan .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01427\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01429\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01429\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01430\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01430\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01431\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01431\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01431\\Bukti-Surat Pernyataan Persetujuan Pihak Penjual  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01431\\Bukti-Surat Pernyataan Persetujuan Pihak Penjual.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01432\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01432\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01432\\Bukti-Surat Keterangan Waris  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01432\\Bukti-Surat Keterangan Waris.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01433\\Bukti Pembayaran-Kwitansi Kosong  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.01433\\Bukti Pembayaran-Kwitansi Kosong.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02167\\Identitas-KK Pemilik-Sugani .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.SP01.02167\\Identitas-KK Pemilik-Sugani.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00104\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00104\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00105\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00105\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00106\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00106\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00107\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00107\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00108\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00108\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00109\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00109\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00110\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00110\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00111\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00111\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00112\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00112\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00113\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00113\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00114\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00114\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00115\\Bukti-AJB-Poce Aloysius   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00115\\Bukti-AJB-Poce Aloysius.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00117\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00117\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00118\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00118\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00119\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00119\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00124\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00124\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00129\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00129\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00130\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00130\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00131\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00131\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00132\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00132\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00136\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00136\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00137\\Bukti-Surat Kuasa   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00137\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00138\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00138\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00146\\Bukti-Surat Pemberitahuan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00146\\Bukti-Surat Pemberitahuan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00903\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00903\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00904\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00904\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00905\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00905\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00906\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00906\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00907\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00907\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00908\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00908\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00909\\Bukti-Surat  Keterangan Terima .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00909\\Bukti-SuratKeterangan Terima.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00909\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00909\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00909\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00909\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00910\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00910\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00911\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00911\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00912\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00912\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00913\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00913\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00914\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00914\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00914\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00914\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00915\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00915\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00916\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00916\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00917\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00917\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00918\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00918\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00919\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00919\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00920\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00920\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00921\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00921\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00922\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00922\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00923\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00923\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00924\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00924\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00925\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00925\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00926\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00926\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00927\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00927\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00928\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00928\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00929\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00929\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00931\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00931\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00932\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00932\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00933\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00933\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00934\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00934\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00935\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00935\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00936\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00936\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00937\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00937\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00938\\Bukti-Surat Kuasa  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.TH01.00938\\Bukti-Surat Kuasa.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00402\\Identitas-KTP Pemilik-Jail   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00402\\Identitas-KTP Pemilik-Jail.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00690\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00690\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00691\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00691\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00692\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00692\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00693\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00693\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00694\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00694\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00695\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00695\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00696\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00696\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00697\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00697\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00698\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00698\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00699\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00699\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00700\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00700\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00701\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00701\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00702\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00702\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00703\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00703\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00703\\Identitas-KTP Pemilik-Jumhari   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00703\\Identitas-KTP Pemilik-Jumhari.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00704\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00704\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00705\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00705\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00706\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00706\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00707\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00707\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00707\\Identitas-KTP Pemilik-Sahadi   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00707\\Identitas-KTP Pemilik-Sahadi.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00708\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00708\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00709\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00709\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00710\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00710\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00711\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00711\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00712\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00712\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00713\\Bukti-Surat Keterangan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00713\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00714\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00714\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00715\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00715\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00716\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00716\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00717\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00717\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00718\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00718\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00719\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00719\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00720\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00720\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00721\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00721\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00722\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00722\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00723\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00723\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00724\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00724\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00725\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00725\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00726\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00726\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00727\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00727\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00728\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00728\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00729\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00729\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00730\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00730\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00731\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00731\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00732\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00732\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00733\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00733\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00734\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00734\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00735\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00735\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00736\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00736\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00737\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00737\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00738\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00738\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00739\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00739\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00740\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00740\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00741\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00741\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00742\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00742\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00743\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00743\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00744\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00744\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00745\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00745\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00745\\Identitas-KTP Pemilik-Sari  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00745\\Identitas-KTP Pemilik-Sari.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00746\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00746\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00747\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00747\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00748\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00748\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00749\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00749\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00750\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00750\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00751\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00751\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00752\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00752\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00753\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00753\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00754\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00754\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00755\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00755\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00756\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00756\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00757\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00757\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00758\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00758\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00759\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00759\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00760\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00760\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00761\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00761\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00762\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00762\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00763\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00763\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00764\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00764\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00765\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00765\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00766\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00766\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00767\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00767\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00768\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00768\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00769\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00769\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00770\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00770\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00771\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00771\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00772\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00772\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00773\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00773\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00774\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00774\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00775\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00775\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00776\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00776\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00777\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00777\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00778\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00778\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00779\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00779\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00780\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00780\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00781\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00781\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00782\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00782\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00783\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00783\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00784\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00784\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00785\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00785\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00786\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00786\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00787\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00787\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00788\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00788\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00789\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00789\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00790\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00790\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00791\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00791\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00792\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00792\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00793\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00793\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00794\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00794\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00795\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00795\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00796\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00796\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00797\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00797\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00797\\Identitas-KTP Pemilik-Armin   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00797\\Identitas-KTP Pemilik-Armin.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00798\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00798\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00799\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00799\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00800\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00800\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00801\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00801\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00802\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00802\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00803\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00803\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00804\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00804\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00805\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00805\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00806\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00806\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00807\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00807\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00808\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00808\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00809\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00809\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00810\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00810\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00811\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00811\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00812\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00812\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00813\\Bukti-Surat Keterangan   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00813\\Bukti-Surat Keterangan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00861\\Identitas-KTP Pemilik-Aridan  .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00861\\Identitas-KTP Pemilik-Aridan.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00873\\Identitas-KK Pemilik-Arbai   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00873\\Identitas-KK Pemilik-Arbai.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00873\\Identitas-KTP Pemilik-Arbai   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00873\\Identitas-KTP Pemilik-Arbai.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00882\\Identitas-KK Pemilik-Arman   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00882\\Identitas-KK Pemilik-Arman.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00882\\Identitas-KTP Pemilik-Arman   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.00882\\Identitas-KTP Pemilik-Arman.pdf",
            'modified_at' => $today,
            ],

            [
            'from' => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01687\\Identitas-KTP Pemilik-Suhaeli   .pdf",
            'to'   => "\\\\{$server_name}\\ATTACHMENT\\DA\\DA_FILES\\T.WB01.01687\\Identitas-KTP Pemilik-Suhaeli.pdf",
            'modified_at' => $today,
            ],


            // BEDA SPASI
];

$renamedCount = 0;
$notRenamedCount = 0;

foreach ($jobs as $i => $job) {
    $from = $job['from'] ?? '';
    $to = $job['to'] ?? '';
    $modifiedAt = $job['modified_at'] ?? null;

    if ($from === '' || $to === '') {
        $notRenamedCount++;
        echo 'Job #' . ($i + 1) . ': invalid config (from/to empty) <br>' . PHP_EOL;
        continue;
    }

    if (!is_file($from)) {
        $notRenamedCount++;
        echo 'Job #' . ($i + 1) . ': source not found -> ' . $from . ' <br>' . PHP_EOL;
        continue;
    }

    if (file_exists($to)) {
        $notRenamedCount++;
        echo 'Job #' . ($i + 1) . ': target already exists -> ' . $to . ' <br>' . PHP_EOL;
        continue;
    }

    $targetDir = dirname($to);
    if (!is_dir($targetDir)) {
        $notRenamedCount++;
        echo 'Job #' . ($i + 1) . ': target folder not found -> ' . $targetDir . ' <br>' . PHP_EOL;
        continue;
    }

    if (!rename($from, $to)) {
        $notRenamedCount++;
        $err = error_get_last();
        $msg = $err['message'] ?? 'unknown error';
        echo 'Job #' . ($i + 1) . ': rename failed -> ' . $msg . ' <br>' . PHP_EOL;
        continue;
    }

    // Rename berhasil dihitung di sini, walaupun touch nanti bisa gagal
    $renamedCount++;

    // Set modified date after rename
    $ts = $modifiedAt ? strtotime($modifiedAt) : time();
    if ($ts === false) {
        echo 'Job #' . ($i + 1) . ': renamed, but invalid modified_at format -> ' . $modifiedAt . ' <br>' . PHP_EOL;
        continue;
    }

    if (touch($to, $ts, $ts)) {
        echo 'Job #' . ($i + 1) . ': renamed + modified date updated <br>'
            . 'FROM: ' . $from . '<br>'
            . 'TO: ' . $to . '<br>'
            . 'MODIFIED: ' . date('Y-m-d H:i:s', $ts) . '<br><br>' . PHP_EOL;
    } else {
        $err = error_get_last();
        $msg = $err['message'] ?? 'unknown error';
        echo 'Job #' . ($i + 1) . ': renamed, but touch failed -> ' . $msg . ' <br>' . PHP_EOL;
    }
}

echo '<hr>' . PHP_EOL;
echo 'Total renamed: ' . $renamedCount . ' <br>' . PHP_EOL;
echo 'Total not renamed: ' . $notRenamedCount . ' <br>' . PHP_EOL;
echo 'Total processed: ' . count($jobs) . ' <br>' . PHP_EOL;
echo 'Job done: ' . $renamedCount . '/' . count($jobs) . ' <br>' . PHP_EOL;