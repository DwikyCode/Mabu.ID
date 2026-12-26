<?php

namespace App\Services;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Menghasilkan rekomendasi lowongan paling sesuai untuk pekerja berdasarkan
 * kombinasi data profil (keahlian/skills, pengalaman, minat, jurusan, bio)
 * dan kecocokan jadwal kuliah (KRS).
 */
class JobRecommendationService
{
    private const CATEGORY_ICONS = [
        'f-b'               => 'local_cafe',
        'admin-operasional' => 'assignment',
        'kasir-retail'      => 'point_of_sale',
        'tutor-edukasi'     => 'school',
        'desain-media'      => 'palette',
    ];

    /**
     * Kata kunci domain per kategori lowongan untuk mencocokkan keahlian/pengalaman/jurusan
     * meskipun judul lowongan tidak memuat frasa yang persis sama.
     *
     * @var array<string, array<int, string>>
     */
    private const CATEGORY_KEYWORDS = [
        'f-b' => [
            'barista', 'kopi', 'coffee', 'latte', 'espresso', 'cafe', 'kafe', 'kedai',
            'f&b', 'fnb', 'food', 'beverage', 'kuliner', 'minuman', 'makanan',
            'waiter', 'waitress', 'server', 'pelayan', 'kitchen', 'dapur', 'cook', 'chef', 'bakery', 'pastry', 'kasir cafe',
        ],
        'admin-operasional' => [
            'admin', 'administrasi', 'operasional', 'data entry', 'excel', 'spreadsheet',
            'microsoft office', 'word', 'arsip', 'sekretaris', 'akuntansi', 'keuangan',
            'manajemen', 'logistik', 'gudang', 'inventory', 'back office', 'pembukuan',
        ],
        'kasir-retail' => [
            'kasir', 'cashier', 'pos', 'retail', 'toko', 'minimarket', 'sales', 'penjualan',
            'spg', 'spb', 'promotor', 'customer service', 'pelayanan', 'frontliner',
            'front office', 'resepsionis', 'receptionist', 'store', 'pramuniaga', 'merchandising',
        ],
        'tutor-edukasi' => [
            'tutor', 'mentor', 'pengajar', 'guru', 'mengajar', 'les', 'privat', 'edukasi',
            'pendidikan', 'bimbel', 'public speaking', 'presentasi', 'komunikasi',
            'mc', 'moderator', 'presenter', 'host', 'host live', 'announcer', 'narator',
            'bahasa inggris', 'english', 'matematika', 'fisika', 'kimia', 'coding', 'pemrograman',
        ],
        'desain-media' => [
            'desain', 'design', 'desainer', 'grafis', 'graphic', 'canva', 'figma',
            'photoshop', 'illustrator', 'coreldraw', 'ui', 'ux', 'video', 'editing',
            'premiere', 'capcut', 'fotografi', 'photographer', 'kamera', 'konten',
            'content creator', 'social media', 'sosmed', 'copywriting', 'dkv', 'multimedia', 'broadcasting',
        ],
    ];

    /**
     * Sinonim / kata terkait untuk skill atau peran umum agar pencocokan lebih relevan.
     *
     * @var array<string, array<int, string>>
     */
    private const SKILL_SYNONYMS = [
        'public speaking' => [
            'public speaking', 'mc', 'master of ceremony', 'host', 'host live', 'presenter',
            'moderator', 'komunikasi', 'presentasi', 'tutor', 'mentor', 'pengajar',
            'spg', 'spb', 'promotor', 'customer service', 'sales', 'front office',
        ],
        'barista' => [
            'barista', 'kopi', 'coffee', 'latte', 'espresso', 'kedai', 'cafe', 'kafe', 'minuman',
        ],
        'kasir' => [
            'kasir', 'cashier', 'pos', 'retail', 'toko', 'pramuniaga', 'customer service',
        ],
        'desain grafis' => [
            'desain', 'design', 'desainer', 'grafis', 'canva', 'figma', 'photoshop', 'illustrator', 'konten',
        ],
        'video editing' => [
            'video', 'editor', 'editing', 'reels', 'tiktok', 'konten', 'content creator', 'multimedia',
        ],
        'social media' => [
            'social media', 'sosmed', 'konten', 'content creator', 'admin sosmed', 'copywriting', 'instagram', 'tiktok',
        ],
        'microsoft excel' => [
            'excel', 'spreadsheet', 'admin', 'administrasi', 'data entry', 'keuangan', 'pembukuan',
        ],
        'customer service' => [
            'customer service', 'pelayanan', 'pelanggan', 'frontliner', 'resepsionis', 'kasir', 'komunikasi',
        ],
    ];

    private const STOP_WORDS = [
        'dan', 'atau', 'yang', 'untuk', 'dengan', 'pada', 'dari', 'dalam', 'sebagai',
        'di', 'ke', 'ini', 'itu', 'juga', 'serta', 'oleh', 'akan', 'bisa', 'dapat',
        'telah', 'sudah', 'masih', 'adalah', 'kerja', 'pekerjaan', 'mahasiswa', 'aktif',
        'part', 'time', 'full', 'shift', 'jam', 'hari', 'bulan', 'tahun', 'pengalaman',
    ];

    public function __construct(private readonly ScheduleMatcherService $scheduleMatcher)
    {
    }

    /**
     * Hitung rekomendasi lowongan paling sesuai untuk user yang sedang login.
     *
     * @return array{
     *     activeSemester: ?string,
     *     mainFreeTime: ?string,
     *     recommendations: Collection<int, JobPosting>,
     *     freeSchedules: array<int, array{day: string, time: string, label: string}>,
     *     totalFreeHours: int
     * }
     */
    public function recommendFor(User $user): array
    {
        $user->loadMissing(['schedules', 'profile', 'dataDiri', 'pengalaman']);

        $appliedJobIds = $user->jobApplications()
            ->pluck('job_posting_id')
            ->all();

        $hasSchedules = $user->schedules->isNotEmpty();
        $scheduleResult = $this->scheduleMatcher->match($user->schedules, $appliedJobIds);
        $profileSignals = $this->extractProfileSignals($user);

        // Jika belum ada jadwal KRS dan profil juga belum punya sinyal (skill/pengalaman/minat/jurusan/bio)
        if (! $hasSchedules && ! $profileSignals['hasSignals']) {
            return [
                'activeSemester'  => null,
                'mainFreeTime'    => null,
                'recommendations' => collect(),
                'freeSchedules'   => [],
                'totalFreeHours'  => 0,
            ];
        }

        // Jika punya jadwal KRS, kandidat diambil dari lowongan yang cocok dengan slot waktu luang.
        // Jika belum punya jadwal KRS tapi punya data profil, kandidat diambil dari semua lowongan aktif
        // dan hanya menampilkan lowongan yang benar-benar cocok dengan profil user.
        if ($hasSchedules) {
            $candidates = $scheduleResult['recommendations'];
        } else {
            $candidates = JobPosting::query()
                ->published()
                ->with('user')
                ->when($appliedJobIds, fn ($q) => $q->whereNotIn('id', $appliedJobIds))
                ->latest('published_at')
                ->get();
        }

        $scored = $candidates
            ->map(function (JobPosting $job) use ($profileSignals, $hasSchedules) {
                $profileEval = $profileSignals['hasSignals']
                    ? $this->evaluateProfileMatch($job, $profileSignals)
                    : ['score' => 0, 'reasons' => []];

                $job->setAttribute('icon', self::CATEGORY_ICONS[$job->category] ?? 'work');

                if (! $hasSchedules) {
                    if ($profileEval['score'] <= 0) {
                        return null;
                    }

                    $percentage = $this->profileScoreToPercentage($profileEval['score']);
                    $job->setAttribute('match_percentage', $percentage);
                    $job->setAttribute('match_reason', $this->formatProfileReason($profileEval['reasons']));
                    $job->setAttribute('_sort_profile', $profileEval['score']);

                    return $job;
                }

                $schedulePct = (int) ($job->getAttribute('match_percentage') ?? 70);
                $scheduleReason = (string) ($job->getAttribute('match_reason') ?? '');

                if ($profileEval['score'] > 0) {
                    $profilePct = $this->profileScoreToPercentage($profileEval['score']);
                    $combinedPct = min(100, (int) round(($schedulePct * 0.4) + ($profilePct * 0.6) + 8));
                    $combinedReason = trim($this->formatProfileReason($profileEval['reasons']) . ' ' . $scheduleReason);

                    $job->setAttribute('match_percentage', $combinedPct);
                    $job->setAttribute('match_reason', $combinedReason);
                    $job->setAttribute('_sort_profile', $profileEval['score']);
                } else {
                    // Tetap tampilkan lowongan yang cocok jadwalnya, namun di bawah lowongan yang juga cocok profil.
                    $adjustedPct = $profileSignals['hasSignals']
                        ? min($schedulePct, 75)
                        : $schedulePct;

                    $job->setAttribute('match_percentage', $adjustedPct);
                    $job->setAttribute('_sort_profile', 0);
                }

                return $job;
            })
            ->filter()
            ->sort(function (JobPosting $a, JobPosting $b) {
                $profA = (int) $a->getAttribute('_sort_profile');
                $profB = (int) $b->getAttribute('_sort_profile');

                // Utamakan lowongan yang cocok dengan profil, lalu skor profil, lalu persentase kecocokan, lalu terbaru.
                return [$profB > 0 ? 1 : 0, $profB, (int) $b->getAttribute('match_percentage'), $b->published_at?->timestamp ?? 0, $b->id]
                    <=> [$profA > 0 ? 1 : 0, $profA, (int) $a->getAttribute('match_percentage'), $a->published_at?->timestamp ?? 0, $a->id];
            })
            ->values();

        return [
            'activeSemester'  => $hasSchedules ? 'KRS Aktif Tersinkron' : null,
            'mainFreeTime'    => $scheduleResult['mainFreeTime'],
            'recommendations' => $scored,
            'freeSchedules'   => $scheduleResult['freeSchedules'],
            'totalFreeHours'  => $scheduleResult['totalFreeHours'],
        ];
    }

    /**
     * Kumpulkan sinyal profil user dari skills, interests, pengalaman, dan data diri.
     *
     * @return array{
     *     hasSignals: bool,
     *     skills: array<int, string>,
     *     interests: array<int, string>,
     *     experiences: array<int, array{position: string, description: string, job_type: ?string}>,
     *     major: string,
     *     bio: string
     * }
     */
    private function extractProfileSignals(User $user): array
    {
        $skills = collect($user->profile?->skills ?? [])
            ->filter(fn ($v) => is_string($v) && trim($v) !== '')
            ->map(fn (string $v) => trim($v))
            ->unique(fn (string $v) => mb_strtolower($v))
            ->values()
            ->all();

        $interests = collect($user->profile?->interests ?? [])
            ->filter(fn ($v) => is_string($v) && trim($v) !== '')
            ->map(fn (string $v) => trim($v))
            ->unique(fn (string $v) => mb_strtolower($v))
            ->values()
            ->all();

        $experiences = $user->pengalaman
            ->map(fn ($exp) => [
                'position'    => trim((string) ($exp->position ?? '')),
                'description' => trim((string) ($exp->description ?? '')),
                'job_type'    => $exp->job_type,
            ])
            ->filter(fn (array $exp) => $exp['position'] !== '' || $exp['description'] !== '')
            ->values()
            ->all();

        $major = trim((string) ($user->dataDiri?->major ?? ''));
        $bio = trim((string) ($user->dataDiri?->bio ?? ''));

        $hasSignals = $skills !== []
            || $interests !== []
            || $experiences !== []
            || $major !== ''
            || $bio !== '';

        return [
            'hasSignals'  => $hasSignals,
            'skills'      => $skills,
            'interests'   => $interests,
            'experiences' => $experiences,
            'major'       => $major,
            'bio'         => $bio,
        ];
    }

    /**
     * Hitung skor kecocokan profil user terhadap satu lowongan beserta alasannya.
     *
     * @param  array{
     *     hasSignals: bool,
     *     skills: array<int, string>,
     *     interests: array<int, string>,
     *     experiences: array<int, array{position: string, description: string, job_type: ?string}>,
     *     major: string,
     *     bio: string
     * }  $signals
     * @return array{score: int, reasons: array<int, string>}
     */
    private function evaluateProfileMatch(JobPosting $job, array $signals): array
    {
        $titleLower = mb_strtolower((string) $job->title);
        $descLower = mb_strtolower((string) $job->description);
        $categoryLabel = mb_strtolower(JobPosting::CATEGORIES[$job->category] ?? '');
        $jobFullText = trim($titleLower . ' ' . $descLower . ' ' . $categoryLabel);

        $score = 0;
        $matchedSkills = [];
        $matchedExperiences = [];
        $matchedInterests = [];
        $matchedMajorOrBio = false;

        // 1. Pengalaman kerja (bobot tertinggi jika posisi/deskripsi cocok)
        foreach ($signals['experiences'] as $exp) {
            $pos = $exp['position'];
            $posScore = 0;

            if ($pos !== '') {
                $posScore = $this->scoreTermAgainstJob($pos, $titleLower, $descLower, $jobFullText, $job->category, 45, 30, 22);
            }

            if ($posScore === 0 && $exp['description'] !== '') {
                $descTokens = $this->meaningfulTokens($exp['description']);
                $hits = 0;
                foreach ($descTokens as $token) {
                    if ($this->containsWord($jobFullText, $token)) {
                        $hits++;
                    }
                }
                if ($hits >= 2) {
                    $posScore = min(24, $hits * 8);
                } elseif ($hits === 1 && $this->inferCategoryFromText($exp['description']) === $job->category) {
                    $posScore = 15;
                }
            }

            if ($posScore > 0) {
                $score += $posScore;
                if ($pos !== '') {
                    $matchedExperiences[] = $pos;
                }
            }
        }

        // 2. Keahlian / Skills
        foreach ($signals['skills'] as $skill) {
            $skillScore = $this->scoreTermAgainstJob($skill, $titleLower, $descLower, $jobFullText, $job->category, 40, 28, 22);
            if ($skillScore > 0) {
                $score += $skillScore;
                $matchedSkills[] = $skill;
            }
        }

        // 3. Minat / Interests
        foreach ($signals['interests'] as $interest) {
            $interestScore = $this->scoreTermAgainstJob($interest, $titleLower, $descLower, $jobFullText, $job->category, 25, 18, 16);
            if ($interestScore > 0) {
                $score += $interestScore;
                $matchedInterests[] = $interest;
            }
        }

        // 4. Jurusan & Bio di Data Diri
        $majorBioScore = 0;
        if ($signals['major'] !== '') {
            $majorBioScore += $this->scoreTermAgainstJob($signals['major'], $titleLower, $descLower, $jobFullText, $job->category, 20, 15, 12);
        }
        if ($signals['bio'] !== '') {
            $bioCategory = $this->inferCategoryFromText($signals['bio']);
            if ($bioCategory !== null && $bioCategory === $job->category) {
                $majorBioScore += 12;
            } else {
                foreach ($this->meaningfulTokens($signals['bio']) as $token) {
                    if ($this->containsWord($titleLower, $token)) {
                        $majorBioScore += 12;
                        break;
                    }
                }
            }
        }
        if ($majorBioScore > 0) {
            $score += min(25, $majorBioScore);
            $matchedMajorOrBio = true;
        }

        $reasons = [];
        if ($matchedExperiences !== []) {
            $reasons[] = 'pengalaman ' . implode(', ', array_slice(array_unique($matchedExperiences), 0, 2));
        }
        if ($matchedSkills !== []) {
            $reasons[] = 'keahlian ' . implode(', ', array_slice(array_unique($matchedSkills), 0, 2));
        }
        if ($matchedInterests !== []) {
            $reasons[] = 'minat ' . implode(', ', array_slice(array_unique($matchedInterests), 0, 2));
        }
        if ($matchedMajorOrBio && $reasons === [] && $signals['major'] !== '') {
            $reasons[] = 'latar belakang ' . $signals['major'];
        } elseif ($matchedMajorOrBio && $reasons === []) {
            $reasons[] = 'profil data dirimu';
        }

        return [
            'score'   => $score,
            'reasons' => $reasons,
        ];
    }

    /**
     * Hitung skor kecocokan satu frasa (skill/pengalaman/minat/jurusan) terhadap lowongan.
     */
    private function scoreTermAgainstJob(
        string $term,
        string $titleLower,
        string $descLower,
        string $jobFullText,
        string $jobCategory,
        int $titleWeight,
        int $descWeight,
        int $domainWeight,
    ): int {
        $normalized = mb_strtolower(trim($term));
        if ($normalized === '') {
            return 0;
        }

        // 1. Cocok langsung di judul lowongan
        if ($this->containsWord($titleLower, $normalized)) {
            return $titleWeight;
        }

        // 2. Cocok langsung di deskripsi atau label kategori lowongan
        if ($this->containsWord($jobFullText, $normalized)) {
            return $descWeight;
        }

        // 3. Cocok melalui kamus sinonim skill/peran (mis. "public speaking" -> MC / Host / Presenter / Tutor)
        foreach (self::SKILL_SYNONYMS as $key => $synonyms) {
            if ($normalized === $key || str_contains($normalized, $key) || str_contains($key, $normalized)) {
                foreach ($synonyms as $synonym) {
                    if ($this->containsWord($titleLower, $synonym)) {
                        return $descWeight + 6;
                    }
                    if ($this->containsWord($descLower, $synonym)) {
                        return $domainWeight + 4;
                    }
                }
            }
        }

        // 4. Cocok per token penting pada judul/deskripsi (mis. "Senior Barista" -> "barista")
        $tokens = $this->meaningfulTokens($normalized);
        foreach ($tokens as $token) {
            if ($this->containsWord($titleLower, $token)) {
                return (int) round($titleWeight * 0.8);
            }
        }
        foreach ($tokens as $token) {
            if ($this->containsWord($descLower, $token)) {
                return (int) round($descWeight * 0.75);
            }
        }

        // 5. Cocok lewat domain kategori (mis. "Latte Art" -> kategori f-b, "Public Speaking" -> tutor-edukasi)
        $inferredCategory = $this->inferCategoryFromText($normalized);
        if ($inferredCategory !== null && $inferredCategory === $jobCategory) {
            return $domainWeight;
        }

        return 0;
    }

    private function inferCategoryFromText(string $text): ?string
    {
        $lower = mb_strtolower($text);
        $bestCategory = null;
        $bestHits = 0;

        foreach (self::CATEGORY_KEYWORDS as $category => $keywords) {
            $hits = 0;
            foreach ($keywords as $keyword) {
                if ($this->containsWord($lower, $keyword)) {
                    $hits++;
                }
            }

            if ($hits > $bestHits) {
                $bestHits = $hits;
                $bestCategory = $category;
            }
        }

        return $bestCategory;
    }

    /**
     * @return array<int, string>
     */
    private function meaningfulTokens(string $text): array
    {
        $parts = preg_split('/[\s,.\-\/&()]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique(array_filter(
            $parts,
            fn (string $token) => mb_strlen($token) >= 3 && ! in_array($token, self::STOP_WORDS, true) && ! ctype_digit($token)
        )));
    }

    private function containsWord(string $haystack, string $needle): bool
    {
        $needle = trim($needle);
        if ($needle === '' || $haystack === '') {
            return false;
        }

        $words = preg_split('/[\s\-]+/u', $needle, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($words === []) {
            return false;
        }

        $pattern = '/(?<![\p{L}\p{N}])' . implode('[\s\-]+', array_map(fn (string $w) => preg_quote($w, '/'), $words)) . '(?![\p{L}\p{N}])/iu';

        return preg_match($pattern, $haystack) === 1;
    }

    private function profileScoreToPercentage(int $score): int
    {
        if ($score <= 0) {
            return 0;
        }

        // 15 -> ~70%, 40 -> ~85%, 70+ -> 95-98%
        return min(98, max(65, 58 + (int) round(min($score, 80) * 0.5)));
    }

    /**
     * @param  array<int, string>  $reasons
     */
    private function formatProfileReason(array $reasons): string
    {
        if ($reasons === []) {
            return 'Sesuai dengan profil dan keahlianmu.';
        }

        if (count($reasons) === 1) {
            return 'Sesuai dengan ' . $reasons[0] . '.';
        }

        $last = array_pop($reasons);

        return 'Sesuai dengan ' . implode(', ', $reasons) . ' dan ' . $last . '.';
    }
}
