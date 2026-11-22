<?php

namespace Database\Seeders;

use App\Models\Crew;
use App\Models\RfidCrew;
use Illuminate\Database\Seeder;

class RfidCrewBackupSeeder extends Seeder
{
    /**
     * Data cadangan 79 kartu RFID crew dari produksi (spintheradiofm.com).
     *
     * @var list<array{name: string, rfid_uid: string, role: string}>
     */
    private const array DATA = [
        ['name' => 'Nurul Afifah Azzahra', 'rfid_uid' => '1859664257', 'role' => 'General Manager'],
        ['name' => 'Fitria Attira', 'rfid_uid' => '1858953601', 'role' => 'Vice General Manager'],
        ['name' => 'Vitroh Maviroh', 'rfid_uid' => '1848960641', 'role' => 'Sekretaris'],
        ['name' => 'Syavirni Dwi Amalia', 'rfid_uid' => '1855850881', 'role' => 'Sekretaris'],
        ['name' => 'Shafa Dhiya Raihanah', 'rfid_uid' => '1547938752', 'role' => 'Bendahara'],
        ['name' => 'Noval Rasyah Kurnia Putra', 'rfid_uid' => '1858683777', 'role' => 'Bendahara'],
        ['name' => 'Allea De Chaelyn Tomo Lawa', 'rfid_uid' => '1854902913', 'role' => 'Head of Podcast'],
        ['name' => 'Ivanda Leona Putri Vabita', 'rfid_uid' => '1853248641', 'role' => 'Announcer'],
        ['name' => 'Ashfaa Atsqya Fernando', 'rfid_uid' => '1547844592', 'role' => 'Announcer'],
        ['name' => 'Belva Vanya Aulia', 'rfid_uid' => '1543806688', 'role' => 'Announcer'],
        ['name' => 'Kahlil Al Fathir', 'rfid_uid' => '1855632257', 'role' => 'Announcer'],
        ['name' => 'Kimberly Valencia', 'rfid_uid' => '1850693761', 'role' => 'Announcer'],
        ['name' => 'Lalia Alina', 'rfid_uid' => '1547677424', 'role' => 'Announcer'],
        ['name' => 'Nail Khairi Nur Hadi', 'rfid_uid' => '1850401921', 'role' => 'Announcer'],
        ['name' => 'Nisrina Ihda Jamaliah', 'rfid_uid' => '1556108272', 'role' => 'Announcer'],
        ['name' => 'Priscilla Christiana Nahadin', 'rfid_uid' => '1861314689', 'role' => 'Announcer'],
        ['name' => 'Rael Nathania Wibowo', 'rfid_uid' => '1852121745', 'role' => 'Announcer'],
        ['name' => 'Saskia Oktaviani', 'rfid_uid' => '1848088193', 'role' => 'Announcer'],
        ['name' => 'Sheriel Zelda Fitriani Cholid', 'rfid_uid' => '1850596481', 'role' => 'Announcer'],
        ['name' => 'Shezza Nadyra Hergianto', 'rfid_uid' => '1846460289', 'role' => 'Announcer'],
        ['name' => 'Shiren Rizkia Fahira', 'rfid_uid' => '1855308929', 'role' => 'Announcer'],
        ['name' => 'Yariza Nafisha Hamzah', 'rfid_uid' => '1552021904', 'role' => 'Announcer'],
        ['name' => 'Salwa Syafira', 'rfid_uid' => '1560009504', 'role' => 'Sound Operator'],
        ['name' => 'Ahmad Faris Firta Budiman', 'rfid_uid' => '1549028336', 'role' => 'Sound Operator'],
        ['name' => 'Audrey Geovanni Rionald Sinaga', 'rfid_uid' => '1550378416', 'role' => 'Sound Operator'],
        ['name' => 'Bimo Septiansyah', 'rfid_uid' => '1550679792', 'role' => 'Sound Operator'],
        ['name' => 'Dhini Aulya', 'rfid_uid' => '1545519088', 'role' => 'Sound Operator'],
        ['name' => 'Fatyanheiza Putri Cahyadi', 'rfid_uid' => '1551170272', 'role' => 'Sound Operator'],
        ['name' => 'Meirina Kartika Rahmah', 'rfid_uid' => '1546088720', 'role' => 'Sound Operator'],
        ['name' => 'Raka Desnoel Sr', 'rfid_uid' => '1554284464', 'role' => 'Sound Operator'],
        ['name' => 'Yohanes Dimas Restu Putra', 'rfid_uid' => '1554742256', 'role' => 'Sound Operator'],
        ['name' => 'Zahra Dinda Rahma Dani', 'rfid_uid' => '1549169744', 'role' => 'Sound Operator'],
        ['name' => 'Satriani', 'rfid_uid' => '1547286496', 'role' => 'Human Resource'],
        ['name' => 'Anggraini Dwina Putri', 'rfid_uid' => '1554243584', 'role' => 'Human Resource'],
        ['name' => 'Azza Nabila Assaida', 'rfid_uid' => '1546903264', 'role' => 'Human Resource'],
        ['name' => 'Dewi Novita Sari', 'rfid_uid' => '1851550593', 'role' => 'Human Resource'],
        ['name' => 'Feby Kumala', 'rfid_uid' => '1860844929', 'role' => 'Human Resource'],
        ['name' => 'Keisha Ann Aida Rahman', 'rfid_uid' => '1554019056', 'role' => 'Human Resource'],
        ['name' => 'Yoga Nanda Saputra', 'rfid_uid' => '1546150640', 'role' => 'Human Resource'],
        ['name' => 'Nayla Agis Maulida', 'rfid_uid' => '1860706705', 'role' => 'Public Relation'],
        ['name' => 'Putri Nabila', 'rfid_uid' => '1546883824', 'role' => 'Partnership'],
        ['name' => 'Azzahra Putri Anastasya', 'rfid_uid' => '1556392960', 'role' => 'Partnership'],
        ['name' => 'Calysta Jauza Faris', 'rfid_uid' => '1560126688', 'role' => 'Partnership'],
        ['name' => 'Divta Dewani Sunandar', 'rfid_uid' => '1545833552', 'role' => 'Partnership'],
        ['name' => 'Shabrina Hilmi Amanu', 'rfid_uid' => '1548050672', 'role' => 'Partnership'],
        ['name' => 'Najla Safira Balqis', 'rfid_uid' => '1854064497', 'role' => 'Media Relation'],
        ['name' => 'Fahri Sohail Risay', 'rfid_uid' => '1544657632', 'role' => 'Media Relation'],
        ['name' => 'Suci Mulia Fitri', 'rfid_uid' => '1557224688', 'role' => 'Media Relation'],
        ['name' => 'Salwa Azzahra Zein', 'rfid_uid' => '1551815696', 'role' => 'Media Relation'],
        ['name' => 'Zafira Jua Santika', 'rfid_uid' => '1548252144', 'role' => 'Media Relation'],
        ['name' => 'Miftah Faradilah', 'rfid_uid' => '1853231761', 'role' => 'Head of Socmed'],
        ['name' => 'Syalloma Zidna Azzahra', 'rfid_uid' => '1856758129', 'role' => 'Creative'],
        ['name' => 'Farah Syifa Annisa Ramadhani', 'rfid_uid' => '1554560480', 'role' => 'Creative'],
        ['name' => 'Ghistyanata Utomo', 'rfid_uid' => '1851393425', 'role' => 'Creative'],
        ['name' => 'Khaira Meizahra', 'rfid_uid' => '1545035696', 'role' => 'Creative'],
        ['name' => 'Nur Annissa', 'rfid_uid' => '1859464065', 'role' => 'Creative'],
        ['name' => 'Salsabila Putri Azhari', 'rfid_uid' => '1846231425', 'role' => 'Creative'],
        ['name' => 'Sayla Ahmad Sumantri Ownie', 'rfid_uid' => '1855265425', 'role' => 'Creative'],
        ['name' => 'Lidya Damayanti', 'rfid_uid' => '1560266224', 'role' => 'Editor Video'],
        ['name' => 'Abdul Zani', 'rfid_uid' => '1548168432', 'role' => 'Editor Video'],
        ['name' => 'Andhika Efran Nurdiansah', 'rfid_uid' => '1557095920', 'role' => 'Editor Video'],
        ['name' => 'Farhan Athallah Shalfianas', 'rfid_uid' => '1559410160', 'role' => 'Editor Video'],
        ['name' => 'Inas Nahiza', 'rfid_uid' => '1556479408', 'role' => 'Editor Video'],
        ['name' => 'Keyro Haqqu Hemiyari', 'rfid_uid' => '1548662000', 'role' => 'Editor Video'],
        ['name' => 'Shofie Queen Hillul Latifah', 'rfid_uid' => '1553529056', 'role' => 'Editor Video'],
        ['name' => 'Chelsea Alya Mukhbita W.', 'rfid_uid' => '1850530945', 'role' => 'Design & Publishing'],
        ['name' => 'Aldelvine Zahyan Annurin', 'rfid_uid' => '1842669921', 'role' => 'Design & Publishing'],
        ['name' => 'Anisya Nurfaidah', 'rfid_uid' => '1855839617', 'role' => 'Design & Publishing'],
        ['name' => 'Calvien Agustian Tacazily', 'rfid_uid' => '1850445953', 'role' => 'Design & Publishing'],
        ['name' => 'Devie Damayanti', 'rfid_uid' => '1556212720', 'role' => 'Design & Publishing'],
        ['name' => 'Fathin Nayla Putri', 'rfid_uid' => '1848542593', 'role' => 'Design & Publishing'],
        ['name' => 'Luthfia Malika', 'rfid_uid' => '1852382353', 'role' => 'Design & Publishing'],
        ['name' => 'Shevia Dwi Lestari', 'rfid_uid' => '1858528113', 'role' => 'Design & Publishing'],
        ['name' => 'Zahra Aulia Nafizza', 'rfid_uid' => '1858191729', 'role' => 'Design & Publishing'],
        ['name' => 'Zhafira Ramadhani', 'rfid_uid' => '1550372832', 'role' => 'Design & Publishing'],
        ['name' => 'Adi Ezra Anthoni', 'rfid_uid' => '1551606240', 'role' => 'Web Development'],
        ['name' => 'Bimo Rajendra Fassah', 'rfid_uid' => '1554872816', 'role' => 'Web Development'],
        ['name' => 'Rafdi Muliawan', 'rfid_uid' => '1547928544', 'role' => 'Web Development'],
        ['name' => 'Rayya Mahira', 'rfid_uid' => '1553714400', 'role' => 'Web Development'],
    ];

    /**
     * Isi tabel crews dan rfid_crews secara idempoten (aman dijalankan berulang kali).
     */
    public function run(): void
    {
        foreach (self::DATA as $item) {
            $crew = Crew::firstOrCreate(
                ['name' => $item['name'], 'role' => $item['role']],
                ['image' => 'logo.png'],
            );

            RfidCrew::updateOrCreate(
                ['rfid_uid' => $item['rfid_uid']],
                ['crew_id' => $crew->id],
            );
        }
    }
}
