<?php namespace Livstag\Neobaraka\Classes;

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
                    'en' => 'METU style multivariable calculus drills.',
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
                            'en' => 'Optimize f subject to g = c using gradients.',
                            'tr' => 'g = c kisiti altinda f yi gradyanlarla optimize et.',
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

        return [
            [
                'id' => 'lm1',
                'prompt' => [
                    'en' => 'Lagrange multipliers are mainly used to…',
                    'tr' => 'Lagrange carpanlari esas olarak sunun icin kullanilir…',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => 'integrate a vector field over a surface',
                        'tr' => 'bir vektor alanini bir yuzey uzerinde integrallemek',
                    ],
                    [
                        'en' => 'find extrema of f subject to a constraint g = c',
                        'tr' => 'g = c kisiti altinda f nin ekstremumlarini bulmak',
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
                    'en' => 'The method finds candidate max/min of f on the level set g = c.',
                    'tr' => 'Yontem, g = c duzey kumesi uzerinde f nin aday max/min noktalarini bulur.',
                ],
                'xp' => 12,
            ],
            [
                'id' => 'lm2',
                'prompt' => [
                    'en' => 'At a constrained extremum (with regular constraint), which relation holds?',
                    'tr' => 'Duzenli bir kisit altinda ekstremumda hangi baginti gecerlidir?',
                ],
                'math' => '\\nabla f = \\lambda \\nabla g',
                'choices' => [
                    [
                        'en' => '\\(\\nabla f = 0\\) and \\(\\nabla g = 0\\) separately',
                        'tr' => '\\(\\nabla f = 0\\) ve \\(\\nabla g = 0\\) ayri ayri',
                    ],
                    [
                        'en' => '\\(\\nabla f\\) is parallel to \\(\\nabla g\\), i.e. \\(\\nabla f = \\lambda \\nabla g\\)',
                        'tr' => '\\(\\nabla f\\), \\(\\nabla g\\) ye paraleldir; yani \\(\\nabla f = \\lambda \\nabla g\\)',
                    ],
                    [
                        'en' => '\\(f = g\\) and \\(\\lambda = 1\\)',
                        'tr' => '\\(f = g\\) ve \\(\\lambda = 1\\)',
                    ],
                    [
                        'en' => '\\(\\mathrm{Hessian}(f) = \\lambda\\,\\mathrm{Hessian}(g)\\)',
                        'tr' => '\\(\\mathrm{Hessian}(f) = \\lambda\\,\\mathrm{Hessian}(g)\\)',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'Gradients must be parallel so there is no feasible direction that increases f.',
                    'tr' => 'Gradyanlar paralel olmali ki f yi artiran uygun bir yon kalmasin.',
                ],
                'xp' => 14,
            ],
            [
                'id' => 'lm3',
                'prompt' => [
                    'en' => 'Geometrically, \\(\\nabla f = \\lambda \\nabla g\\) means…',
                    'tr' => 'Geometrik olarak \\(\\nabla f = \\lambda \\nabla g\\) ne anlama gelir?',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => 'the level curves of f and g are tangent',
                        'tr' => 'f ve g nin duzey egrileri tegettir',
                    ],
                    [
                        'en' => 'f and g are orthogonal polynomials',
                        'tr' => 'f ve g ortogonal polinomlardir',
                    ],
                    [
                        'en' => 'the constraint surface has zero curvature',
                        'tr' => 'kisit yuzeyinin egriligi sifirdir',
                    ],
                    [
                        'en' => 'f is constant everywhere',
                        'tr' => 'f her yerde sabittir',
                    ],
                ],
                'correct' => 0,
                'explain' => [
                    'en' => 'Shared normals imply the contours touch; that is the first-order necessary condition.',
                    'tr' => 'Ortak normaller, konturlarin degdigini gosterir; bu birinci mertebe gerekli kosuldur.',
                ],
                'xp' => 12,
            ],
            [
                'id' => 'lm4',
                'prompt' => [
                    'en' => 'Maximize f(x,y)=x+y on x^2+y^2=1. A correct Lagrange setup is…',
                    'tr' => 'x^2+y^2=1 uzerinde f(x,y)=x+y yi maksimize et. Dogru Lagrange kurulumu…',
                ],
                'math' => 'f(x,y)=x+y,\\quad g(x,y)=x^2+y^2-1',
                'choices' => [
                    [
                        'en' => '\\(\\nabla f=(1,1)\\), \\(\\nabla g=(2x,2y)\\), plus \\(x^2+y^2=1\\)',
                        'tr' => '\\(\\nabla f=(1,1)\\), \\(\\nabla g=(2x,2y)\\) ve \\(x^2+y^2=1\\)',
                    ],
                    [
                        'en' => '\\(\\nabla f=(x,y)\\), \\(\\nabla g=(1,1)\\), plus \\(x+y=1\\)',
                        'tr' => '\\(\\nabla f=(x,y)\\), \\(\\nabla g=(1,1)\\) ve \\(x+y=1\\)',
                    ],
                    [
                        'en' => 'only solve \\(x+y=1\\) with no gradients',
                        'tr' => 'gradyan olmadan sadece \\(x+y=1\\) coz',
                    ],
                    [
                        'en' => 'set \\(f=g\\) and ignore \\(\\lambda\\)',
                        'tr' => '\\(f=g\\) yaz ve \\(\\lambda\\) yi yok say',
                    ],
                ],
                'correct' => 0,
                'explain' => [
                    'en' => 'Equate \\((1,1)=\\lambda(2x,2y)\\) and keep the circle constraint.',
                    'tr' => '\\((1,1)=\\lambda(2x,2y)\\) yaz ve cember kisitini koru.',
                ],
                'xp' => 16,
            ],
            [
                'id' => 'lm5',
                'prompt' => [
                    'en' => 'For f=x+y on the unit circle, the maximum value is…',
                    'tr' => 'Birim cember uzerinde f=x+y icin maksimum deger…',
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
                    'en' => 'From \\((1,1)=\\lambda(2x,2y)\\) one gets \\(x=y\\), so \\(2x^2=1\\) and \\(f=\\sqrt{2}\\) at the outer point.',
                    'tr' => '\\((1,1)=\\lambda(2x,2y)\\) den \\(x=y\\) gelir; \\(2x^2=1\\) ve distaki noktada \\(f=\\sqrt{2}\\).',
                ],
                'xp' => 16,
            ],
            [
                'id' => 'lm6',
                'prompt' => [
                    'en' => 'The multiplier \\(\\lambda\\) often represents…',
                    'tr' => '\\(\\lambda\\) carpani genellikle sunu temsil eder…',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => 'the volume enclosed by \\(g=c\\)',
                        'tr' => '\\(g=c\\) nin kapladigi hacmi',
                    ],
                    [
                        'en' => 'how fast the optimal \\(f\\) changes if the constraint constant \\(c\\) moves',
                        'tr' => 'kisit sabiti \\(c\\) degisince optimal \\(f\\) nin ne kadar hizli degistigini',
                    ],
                    [
                        'en' => 'the determinant of the Jacobian of \\(g\\)',
                        'tr' => '\\(g\\) nin Jacobian determinantini',
                    ],
                    [
                        'en' => 'a Lagrange remainder in Taylor series',
                        'tr' => 'Taylor serisindeki Lagrange kalanini',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'Sensitivity: \\(df^*/dc\\) relates to \\(\\lambda\\) for many standard setups.',
                    'tr' => 'Duyarlilik: bircok standart kurulumda \\(df^*/dc\\), \\(\\lambda\\) ile iliskilidir.',
                ],
                'xp' => 12,
            ],
            [
                'id' => 'lm7',
                'prompt' => [
                    'en' => 'A regularity assumption usually needed is…',
                    'tr' => 'Genelde gereken duzenlilik varsayimi…',
                ],
                'math' => null,
                'choices' => [
                    [
                        'en' => 'f must be linear',
                        'tr' => 'f lineer olmali',
                    ],
                    [
                        'en' => '\\(\\nabla g \\neq 0\\) at the point (constraint qualification)',
                        'tr' => 'noktada \\(\\nabla g \\neq 0\\) (kisit yeterliligi)',
                    ],
                    [
                        'en' => 'g must be a polynomial of degree 2',
                        'tr' => 'g ikinci dereceden polinom olmali',
                    ],
                    [
                        'en' => 'the domain must be discrete',
                        'tr' => 'tanim kumesi ayrik olmali',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'If \\(\\nabla g=0\\) the parallel-gradient picture can fail; those points need separate checks.',
                    'tr' => '\\(\\nabla g=0\\) ise paralel-gradyan resmi bozulabilir; bu noktalar ayri kontrol edilmeli.',
                ],
                'xp' => 14,
            ],
            [
                'id' => 'lm8',
                'prompt' => [
                    'en' => 'With two constraints \\(g=c\\) and \\(h=d\\) in \\(\\mathbb{R}^3\\), the condition becomes…',
                    'tr' => '\\(\\mathbb{R}^3\\) te iki kisit \\(g=c\\) ve \\(h=d\\) varken kosul…',
                ],
                'math' => '\\nabla f = \\lambda \\nabla g + \\mu \\nabla h',
                'choices' => [
                    [
                        'en' => '\\(\\nabla f\\) must vanish alone',
                        'tr' => '\\(\\nabla f\\) tek basina sifir olmali',
                    ],
                    [
                        'en' => '\\(\\nabla f\\) lies in the span of \\(\\nabla g\\) and \\(\\nabla h\\)',
                        'tr' => '\\(\\nabla f\\), \\(\\nabla g\\) ve \\(\\nabla h\\) nin gerdigi uzaydadir',
                    ],
                    [
                        'en' => 'only \\(\\lambda\\) is used; \\(\\mu\\) is always zero',
                        'tr' => 'sadece \\(\\lambda\\) kullanilir; \\(\\mu\\) hep sifirdir',
                    ],
                    [
                        'en' => '\\(f=g+h\\)',
                        'tr' => '\\(f=g+h\\)',
                    ],
                ],
                'correct' => 1,
                'explain' => [
                    'en' => 'Two multipliers appear; \\(\\nabla f\\) is a linear combination of the constraint gradients.',
                    'tr' => 'Iki carpan cikar; \\(\\nabla f\\), kisit gradyanlarinin lineer bilesimidir.',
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
     * @return array{ok:bool,correct?:bool,xpGained?:int,progress?:array,explain?:string,error?:string,friends?:array}
     */
    public static function answer($userId, $lessonId, $questionId, $choice, $lang = 'en')
    {
        $lang = self::normalizeLang($lang);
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
        if ($correct && !$already) {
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
