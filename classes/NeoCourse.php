<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\DB;
use Livstag\Neobaraka\Models\CourseProgress;
use Livstag\Neobaraka\Models\Follower;
use Livstag\Neobaraka\Models\User;

class NeoCourse
{
    public static function normalizeLang($lang)
    {
        $lang = strtolower(trim((string) $lang));
        return $lang === 'tr' ? 'tr' : 'en';
    }

    public static function pick($value, $lang)
    {
        $lang = self::normalizeLang($lang);
        if (is_array($value)) {
            if (isset($value[$lang]) && $value[$lang] !== '') {
                return $value[$lang];
            }
            if (isset($value['en'])) {
                return $value['en'];
            }
            if (isset($value['tr'])) {
                return $value['tr'];
            }
            return '';
        }
        return $value;
    }

    public static function catalog()
    {
        return [
            [
                'id' => 'math120',
                'code' => 'MATH 120',
                'title' => [
                    'en' => 'Calculus of Several Variables',
                    'tr' => 'Cok Degiskenli Kalkulus',
                ],
                'blurb' => [
                    'en' => 'METU-style multivariable calculus drills.',
                    'tr' => 'ODTU tarzi cok degiskenli kalkulus alistirmalari.',
                ],
                'chapters' => [
                    [
                        'id' => '14.3',
                        'lessonId' => 'math120-14-3',
                        'title' => [
                            'en' => 'Lagrange multipliers',
                            'tr' => 'Lagrange carpanlari',
                        ],
                        'blurb' => [
                            'en' => 'Optimize \\(f\\) subject to \\(g=c\\) using gradients.',
                            'tr' => '\\(g=c\\) kisiti altinda \\(f\\) yi gradyanlarla optimize et.',
                        ],
                        'questionCount' => count(self::lessonQuestions('math120-14-3')),
                    ],
                ],
            ],
        ];
    }

    public static function localizedCatalog($lang)
    {
        $lang = self::normalizeLang($lang);
        $out = [];
        foreach (self::catalog() as $course) {
            $chapters = [];
            foreach ($course['chapters'] as $ch) {
                $chapters[] = [
                    'id' => $ch['id'],
                    'lessonId' => $ch['lessonId'],
                    'title' => self::pick($ch['title'], $lang),
                    'titleEn' => self::pick($ch['title'], 'en'),
                    'titleTr' => self::pick($ch['title'], 'tr'),
                    'blurb' => self::pick($ch['blurb'], $lang),
                    'questionCount' => (int) $ch['questionCount'],
                ];
            }
            $out[] = [
                'id' => $course['id'],
                'code' => $course['code'],
                'title' => self::pick($course['title'], $lang),
                'titleEn' => self::pick($course['title'], 'en'),
                'titleTr' => self::pick($course['title'], 'tr'),
                'blurb' => self::pick($course['blurb'], $lang),
                'chapters' => $chapters,
            ];
        }
        return $out;
    }

    public static function lessonMeta($lessonId, $lang = 'en')
    {
        $lang = self::normalizeLang($lang);
        foreach (self::catalog() as $course) {
            foreach ($course['chapters'] as $chapter) {
                if ($chapter['lessonId'] === $lessonId) {
                    return [
                        'courseId' => $course['id'],
                        'courseCode' => $course['code'],
                        'courseTitle' => self::pick($course['title'], $lang),
                        'chapterId' => $chapter['id'],
                        'lessonId' => $chapter['lessonId'],
                        'title' => self::pick($chapter['title'], $lang),
                        'blurb' => self::pick($chapter['blurb'], $lang),
                    ];
                }
            }
        }
        return null;
    }

    public static function lessonQuestions($lessonId)
    {
        if ($lessonId !== 'math120-14-3') {
            return [];
        }

        // MATH 120 / multivariable calculus: Lagrange multipliers drill.
        // Convention used here (Stewart-style): maximize/minimize f subject to g = c
        // via nabla f = lambda nabla g together with the constraint.
        return [
            [
                'id' => 'lm1',
                'prompt' => [
                    'en' => 'The method of Lagrange multipliers is used to…',
                    'tr' => 'Lagrange carpanlari yontemi sunun icin kullanilir…',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => 'integrate a vector field over a surface',
                        'tr' => 'bir vektor alanini bir yuzey uzerinde integrallemek',
                    ],
                    [
                        'en' => 'find extrema of \\(f\\) subject to a constraint \\(g=c\\)',
                        'tr' => '\\(g=c\\) kisiti altinda \\(f\\) nin ekstremumlarini bulmak',
                    ],
                    [
                        'en' => 'compute the curl of a gradient',
                        'tr' => 'bir gradyanin curlunu hesaplamak',
                    ],
                    [
                        'en' => 'solve linear systems by row reduction',
                        'tr' => 'lineer sistemleri satir indirgeme ile cozmek',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'It produces candidate max/min points of \\(f\\) on the constraint set \\(g=c\\).',
                    'tr' => '\\(g=c\\) kisit kumesi uzerinde \\(f\\) icin aday max/min noktalari uretir.',
                ],
                'xp' => 12,
            ],
            [
                'id' => 'lm2',
                'prompt' => [
                    'en' => 'If \\((x_0,y_0)\\) is a local extremum of \\(f\\) on \\(g=c\\) and \\(\\nabla g(x_0,y_0)\\neq\\mathbf{0}\\), then there exists \\(\\lambda\\) such that…',
                    'tr' => '\\((x_0,y_0)\\), \\(g=c\\) uzerinde \\(f\\) nin yerel ekstremumuysa ve \\(\\nabla g(x_0,y_0)\\neq\\mathbf{0}\\) ise, oyle bir \\(\\lambda\\) vardir ki…',
                ],
                'math' => '\\nabla f = \\lambda \\nabla g',
                'choices' => [
                    [
                        'en' => '\\(\\nabla f=\\mathbf{0}\\) and \\(\\nabla g=\\mathbf{0}\\) at that point',
                        'tr' => 'o noktada \\(\\nabla f=\\mathbf{0}\\) ve \\(\\nabla g=\\mathbf{0}\\)',
                    ],
                    [
                        'en' => '\\(\\nabla f\\) is parallel to \\(\\nabla g\\): \\(\\nabla f=\\lambda\\nabla g\\)',
                        'tr' => '\\(\\nabla f\\), \\(\\nabla g\\) ye paraleldir: \\(\\nabla f=\\lambda\\nabla g\\)',
                    ],
                    [
                        'en' => '\\(f=g\\) and \\(\\lambda=1\\)',
                        'tr' => '\\(f=g\\) ve \\(\\lambda=1\\)',
                    ],
                    [
                        'en' => 'the Hessians satisfy \\(H_f=\\lambda H_g\\)',
                        'tr' => 'Hessianlar \\(H_f=\\lambda H_g\\) saglar',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'Otherwise there would be a feasible tangent direction along which \\(f\\) still increases or decreases.',
                    'tr' => 'Aksi halde \\(f\\) nin arttigi veya azaldigi uygun bir teget yon kalir.',
                ],
                'xp' => 14,
            ],
            [
                'id' => 'lm3',
                'prompt' => [
                    'en' => 'Geometrically, \\(\\nabla f=\\lambda\\nabla g\\) at a point on \\(g=c\\) means…',
                    'tr' => 'Geometrik olarak, \\(g=c\\) uzerindeki bir noktada \\(\\nabla f=\\lambda\\nabla g\\) demek…',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => 'the level curve of \\(f\\) through that point is tangent to the constraint curve \\(g=c\\)',
                        'tr' => 'o noktadan gecen \\(f\\) duzey egrisi, \\(g=c\\) kisit egrisine tegettir',
                    ],
                    [
                        'en' => '\\(f\\) and \\(g\\) are orthogonal polynomials',
                        'tr' => '\\(f\\) ve \\(g\\) ortogonal polinomlardir',
                    ],
                    [
                        'en' => 'the constraint curve has zero curvature',
                        'tr' => 'kisit egrisinin egriligi sifirdir',
                    ],
                    [
                        'en' => '\\(f\\) is constant on the whole plane',
                        'tr' => '\\(f\\) tum duzlemde sabittir',
                    ],
                ],
                'correct' => 0,
                'explain' => [
                    'en' => 'Equal normals mean the contours touch; that is the first-order necessary condition.',
                    'tr' => 'Ayni normal, konturlarin degmesi demektir; bu birinci mertebe gerekli kosuldur.',
                ],
                'xp' => 12,
            ],
            [
                'id' => 'lm4',
                'prompt' => [
                    'en' => 'Maximize \\(f(x,y)=x+y\\) subject to \\(x^2+y^2=1\\). Which system is the correct Lagrange setup?',
                    'tr' => '\\(x^2+y^2=1\\) kisiti altinda \\(f(x,y)=x+y\\) yi maksimize et. Dogru Lagrange sistemi hangisi?',
                ],
                'math' => 'f(x,y)=x+y,\\qquad g(x,y)=x^2+y^2',
                'choices' => [
                    [
                        'en' => '\\(1=2\\lambda x\\), \\(1=2\\lambda y\\), \\(x^2+y^2=1\\)',
                        'tr' => '\\(1=2\\lambda x\\), \\(1=2\\lambda y\\), \\(x^2+y^2=1\\)',
                    ],
                    [
                        'en' => '\\(x=\\lambda\\), \\(y=\\lambda\\), \\(x+y=1\\)',
                        'tr' => '\\(x=\\lambda\\), \\(y=\\lambda\\), \\(x+y=1\\)',
                    ],
                    [
                        'en' => '\\(1=\\lambda x\\), \\(1=\\lambda y\\), \\(x^2+y^2=0\\)',
                        'tr' => '\\(1=\\lambda x\\), \\(1=\\lambda y\\), \\(x^2+y^2=0\\)',
                    ],
                    [
                        'en' => 'only \\(x+y=1\\), no gradient equations',
                        'tr' => 'sadece \\(x+y=1\\); gradyan denklemi yok',
                    ],
                ],
                'correct' => 0,
                'explain' => [
                    'en' => 'With \\(g=x^2+y^2\\) one has \\(\\nabla f=(1,1)\\) and \\(\\nabla g=(2x,2y)\\), so \\((1,1)=\\lambda(2x,2y)\\) plus the circle.',
                    'tr' => '\\(g=x^2+y^2\\) iken \\(\\nabla f=(1,1)\\) ve \\(\\nabla g=(2x,2y)\\); yani \\((1,1)=\\lambda(2x,2y)\\) ve cember kisiti.',
                ],
                'xp' => 16,
            ],
            [
                'id' => 'lm5',
                'prompt' => [
                    'en' => 'For \\(f(x,y)=x+y\\) on \\(x^2+y^2=1\\), the maximum value is…',
                    'tr' => '\\(x^2+y^2=1\\) uzerinde \\(f(x,y)=x+y\\) icin maksimum deger…',
                ],
                'math' => null,
                'choices' => [
                    ['en' => '\\(0\\)', 'tr' => '\\(0\\)'],
                    ['en' => '\\(1\\)', 'tr' => '\\(1\\)'],
                    ['en' => '\\(\\sqrt{2}\\)', 'tr' => '\\(\\sqrt{2}\\)'],
                    ['en' => '\\(2\\)', 'tr' => '\\(2\\)'],
                ],
                'correct' => 2,
                'explain' => [
                    'en' => 'From \\(1=2\\lambda x=2\\lambda y\\) one gets \\(x=y\\). Then \\(2x^2=1\\), so the candidates are \\(\\pm(1/\\sqrt{2},1/\\sqrt{2})\\). At the positive point, \\(f=\\sqrt{2}\\); at the negative point, \\(f=-\\sqrt{2}\\).',
                    'tr' => '\\(1=2\\lambda x=2\\lambda y\\) den \\(x=y\\) gelir. \\(2x^2=1\\) ile adaylar \\(\\pm(1/\\sqrt{2},1/\\sqrt{2})\\). Pozitif noktada \\(f=\\sqrt{2}\\), negatifte \\(f=-\\sqrt{2}\\).',
                ],
                'xp' => 16,
            ],
            [
                'id' => 'lm6',
                'prompt' => [
                    'en' => 'For the problem “optimize \\(f\\) subject to \\(g(x,y)=c\\)” with \\(\\nabla f=\\lambda\\nabla g\\), the multiplier \\(\\lambda\\) measures…',
                    'tr' => '\\(g(x,y)=c\\) kisiti altinda \\(f\\) yi optimize ederken \\(\\nabla f=\\lambda\\nabla g\\) kullaniliyorsa, \\(\\lambda\\) sunu olcer…',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => 'the area enclosed by \\(g=c\\)',
                        'tr' => '\\(g=c\\) nin kapattigi alani',
                    ],
                    [
                        'en' => 'the rate of change of the optimal value of \\(f\\) when \\(c\\) changes: \\(\\dfrac{d}{dc}f^*=\\lambda\\)',
                        'tr' => '\\(c\\) degisirken optimal \\(f\\) degerinin degisim hizini: \\(\\dfrac{d}{dc}f^*=\\lambda\\)',
                    ],
                    [
                        'en' => 'the determinant of the Jacobian of \\(g\\)',
                        'tr' => '\\(g\\) nin Jacobian determinantini',
                    ],
                    [
                        'en' => 'a remainder term in a Taylor expansion',
                        'tr' => 'Taylor acilimindeki bir kalan terimi',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'Under this common sign convention, \\(\\lambda\\) is the sensitivity of the optimal value to the constraint level \\(c\\).',
                    'tr' => 'Bu yaygin isaret uzlasiminda \\(\\lambda\\), optimal degerin kisit seviyesi \\(c\\) ye duyarliligidir.',
                ],
                'xp' => 12,
            ],
            [
                'id' => 'lm7',
                'prompt' => [
                    'en' => 'Which hypothesis is required at the candidate point for the basic Lagrange theorem?',
                    'tr' => 'Temel Lagrange teoremi icin aday noktada hangi varsayim gerekir?',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => '\\(f\\) must be a linear function',
                        'tr' => '\\(f\\) lineer bir fonksiyon olmali',
                    ],
                    [
                        'en' => '\\(\\nabla g\\neq\\mathbf{0}\\) (constraint qualification)',
                        'tr' => '\\(\\nabla g\\neq\\mathbf{0}\\) (kisit yeterliligi)',
                    ],
                    [
                        'en' => '\\(g\\) must be a quadratic polynomial',
                        'tr' => '\\(g\\) ikinci dereceden bir polinom olmali',
                    ],
                    [
                        'en' => 'the domain must be a discrete set',
                        'tr' => 'tanim kumesi ayrik olmali',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'If \\(\\nabla g=\\mathbf{0}\\), the parallel-gradient condition can fail and those points must be checked separately.',
                    'tr' => '\\(\\nabla g=\\mathbf{0}\\) ise paralel-gradyan kosulu bozulabilir; bu noktalar ayri kontrol edilmelidir.',
                ],
                'xp' => 14,
            ],
            [
                'id' => 'lm8',
                'prompt' => [
                    'en' => 'In \\(\\mathbb{R}^3\\), with two independent constraints \\(g=c\\) and \\(h=d\\), the first-order condition is…',
                    'tr' => '\\(\\mathbb{R}^3\\) te iki bagimsiz kisit \\(g=c\\) ve \\(h=d\\) varken birinci mertebe kosul…',
                ],
                'math' => '\\nabla f = \\lambda \\nabla g + \\mu \\nabla h',
                'choices' => [
                    [
                        'en' => '\\(\\nabla f=\\mathbf{0}\\) by itself',
                        'tr' => 'tek basina \\(\\nabla f=\\mathbf{0}\\)',
                    ],
                    [
                        'en' => '\\(\\nabla f\\) lies in the span of \\(\\nabla g\\) and \\(\\nabla h\\)',
                        'tr' => '\\(\\nabla f\\), \\(\\nabla g\\) ve \\(\\nabla h\\) nin gerdigi uzaydadir',
                    ],
                    [
                        'en' => 'only one multiplier appears; \\(\\mu\\) is always zero',
                        'tr' => 'tek carpan yeter; \\(\\mu\\) hep sifirdir',
                    ],
                    [
                        'en' => '\\(f=g+h\\)',
                        'tr' => '\\(f=g+h\\)',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'Two multipliers appear: \\(\\nabla f=\\lambda\\nabla g+\\mu\\nabla h\\), provided \\(\\nabla g\\) and \\(\\nabla h\\) are linearly independent.',
                    'tr' => 'Iki carpan cikar: \\(\\nabla f=\\lambda\\nabla g+\\mu\\nabla h\\); bunun icin \\(\\nabla g\\) ile \\(\\nabla h\\) lineer bagimsiz olmalidir.',
                ],
                'xp' => 14,
            ],
        ];
    }

    public static function publicQuestions($lessonId, $lang = 'en')
    {
        $lang = self::normalizeLang($lang);
        $out = [];
        foreach (self::lessonQuestions($lessonId) as $q) {
            $choices = [];
            foreach ($q['choices'] as $choice) {
                $choices[] = self::pick($choice, $lang);
            }
            $out[] = [
                'id' => $q['id'],
                'prompt' => self::pick($q['prompt'], $lang),
                'math' => $q['math'],
                'choices' => $choices,
                'xp' => (int) $q['xp'],
            ];
        }
        return $out;
    }

    public static function findQuestion($lessonId, $questionId)
    {
        foreach (self::lessonQuestions($lessonId) as $q) {
            if ($q['id'] === $questionId) {
                return $q;
            }
        }
        return null;
    }

    public static function progressFor($userId, $lessonId)
    {
        $row = CourseProgress::where('user_id', (int) $userId)
            ->where('lesson_id', $lessonId)
            ->first();
        if (!$row) {
            return [
                'xp' => 0,
                'correctCount' => 0,
                'attemptCount' => 0,
                'answered' => [],
                'totalQuestions' => count(self::lessonQuestions($lessonId)),
            ];
        }
        return [
            'xp' => (int) $row->xp,
            'correctCount' => (int) $row->correct_count,
            'attemptCount' => (int) $row->attempt_count,
            'answered' => $row->answeredIds(),
            'totalQuestions' => count(self::lessonQuestions($lessonId)),
        ];
    }

    public static function friendsBoard($userId, $lessonId)
    {
        $followIds = Follower::where('follower_id', (int) $userId)->pluck('followed_id')->all();
        $ids = array_values(array_unique(array_merge([(int) $userId], array_map('intval', $followIds))));
        if (!$ids) {
            return [];
        }

        Avatars::load($ids);
        $users = User::whereIn('id', $ids)->get()->keyBy('id');
        $rows = CourseProgress::where('lesson_id', $lessonId)
            ->whereIn('user_id', $ids)
            ->get()
            ->keyBy('user_id');

        $board = [];
        foreach ($ids as $uid) {
            $user = $users->get($uid);
            if (!$user) {
                continue;
            }
            $prog = $rows->get($uid);
            $board[] = [
                'username' => ApiResponse::decodeLabel($user->username),
                'avatar' => Avatars::urlFor($uid),
                'xp' => $prog ? (int) $prog->xp : 0,
                'correctCount' => $prog ? (int) $prog->correct_count : 0,
                'me' => $uid === (int) $userId,
            ];
        }

        usort($board, function ($a, $b) {
            if ($a['xp'] !== $b['xp']) {
                return $b['xp'] - $a['xp'];
            }
            return strcasecmp($a['username'], $b['username']);
        });

        return $board;
    }

    public static function courseXpMap($userId)
    {
        $rows = CourseProgress::where('user_id', (int) $userId)->get();
        $map = [];
        foreach ($rows as $row) {
            $map[$row->lesson_id] = (int) $row->xp;
        }
        return $map;
    }

    /**
     * Global XP ranking across all lessons.
     */
    public static function hallOfFame($limit = 25, $viewerId = null)
    {
        $limit = max(1, min(50, (int) $limit));
        $rows = DB::table('livstag_neobaraka_course_progress')
            ->select('user_id', DB::raw('SUM(xp) as total_xp'), DB::raw('SUM(correct_count) as total_correct'))
            ->groupBy('user_id')
            ->havingRaw('SUM(xp) > 0')
            ->orderByDesc('total_xp')
            ->orderBy('user_id')
            ->limit($limit)
            ->get();

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) $row->user_id;
        }
        if (!$ids) {
            return [];
        }

        Avatars::load($ids);
        $users = User::whereIn('id', $ids)->get()->keyBy('id');
        $board = [];
        $rank = 0;
        foreach ($rows as $row) {
            $uid = (int) $row->user_id;
            $user = $users->get($uid);
            if (!$user) {
                continue;
            }
            $rank++;
            $board[] = [
                'rank' => $rank,
                'username' => ApiResponse::decodeLabel($user->username),
                'avatar' => Avatars::urlFor($uid),
                'xp' => (int) $row->total_xp,
                'correctCount' => (int) $row->total_correct,
                'me' => $viewerId ? $uid === (int) $viewerId : false,
            ];
        }
        return $board;
    }

    /**
     * @return array{ok:bool,correct?:bool,xpGained?:int,progress?:array,explain?:string,error?:string,friends?:array}
     */
    public static function answer($userId, $lessonId, $questionId, $choice, $lang = 'en', $practice = false)
    {
        $lang = self::normalizeLang($lang);
        $practice = (bool) $practice;
        $meta = self::lessonMeta($lessonId, $lang);
        if (!$meta) {
            return ['ok' => false, 'error' => 'Lesson not found.'];
        }
        $q = self::findQuestion($lessonId, $questionId);
        if (!$q) {
            return ['ok' => false, 'error' => 'Question not found.'];
        }
        $choice = (int) $choice;
        if ($choice < 0 || $choice >= count($q['choices'])) {
            return ['ok' => false, 'error' => 'Invalid choice.'];
        }

        $row = CourseProgress::where('user_id', (int) $userId)
            ->where('lesson_id', $lessonId)
            ->first();
        if (!$row) {
            $row = new CourseProgress();
            $row->user_id = (int) $userId;
            $row->lesson_id = $lessonId;
            $row->xp = 0;
            $row->correct_count = 0;
            $row->attempt_count = 0;
            $row->setAnsweredIds([]);
        }

        $answered = $row->answeredIds();
        $already = in_array($questionId, $answered, true);
        $row->attempt_count = (int) $row->attempt_count + 1;

        $correct = $choice === (int) $q['correct'];
        $xpGained = 0;
        // Practice / restart runs never award XP or mark new answers.
        if ($correct && !$already && !$practice) {
            $xpGained = (int) $q['xp'];
            $row->xp = (int) $row->xp + $xpGained;
            $row->correct_count = (int) $row->correct_count + 1;
            $answered[] = $questionId;
            $row->setAnsweredIds($answered);
        }
        $row->save();

        return [
            'ok' => true,
            'correct' => $correct,
            'xpGained' => $xpGained,
            'explain' => self::pick($q['explain'], $lang),
            'progress' => self::progressFor($userId, $lessonId),
            'friends' => self::friendsBoard($userId, $lessonId),
        ];
    }
}
