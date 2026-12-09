<?php namespace Livstag\Neobaraka\Classes;

use Livstag\Neobaraka\Models\CourseProgress;
use Livstag\Neobaraka\Models\Follower;
use Livstag\Neobaraka\Models\User;

class NeoCourse
{
    public static function catalog()
    {
        return [
            [
                'id' => 'math120',
                'code' => 'MATH 120',
                'title' => 'Calculus of Several Variables',
                'blurb' => 'METU style multivariable calculus drills.',
                'chapters' => [
                    [
                        'id' => '14.3',
                        'lessonId' => 'math120-14-3',
                        'title' => 'Lagrange multipliers',
                        'blurb' => 'Optimize f subject to g = c using gradients.',
                        'questionCount' => count(self::lessonQuestions('math120-14-3')),
                    ],
                ],
            ],
        ];
    }

    public static function lessonMeta($lessonId)
    {
        foreach (self::catalog() as $course) {
            foreach ($course['chapters'] as $chapter) {
                if ($chapter['lessonId'] === $lessonId) {
                    return [
                        'courseId' => $course['id'],
                        'courseCode' => $course['code'],
                        'courseTitle' => $course['title'],
                        'chapterId' => $chapter['id'],
                        'lessonId' => $chapter['lessonId'],
                        'title' => $chapter['title'],
                        'blurb' => $chapter['blurb'],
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
                'prompt' => 'Lagrange multipliers are mainly used to…',
                'math' => null,
                'choices' => [
                    'integrate a vector field over a surface',
                    'find extrema of f subject to a constraint g = c',
                    'compute the curl of a gradient',
                    'solve linear systems by row reduction',
                ],
                'correct' => 1,
                'explain' => 'The method finds candidate max/min of f on the level set g = c.',
                'xp' => 12,
            ],
            [
                'id' => 'lm2',
                'prompt' => 'At a constrained extremum (with regular constraint), which relation holds?',
                'math' => '\\nabla f = \\lambda \\nabla g',
                'choices' => [
                    '\\nabla f = 0 and \\nabla g = 0 separately',
                    '\\nabla f is parallel to \\nabla g, i.e. \\nabla f = \\lambda \\nabla g',
                    'f = g and \\lambda = 1',
                    'Hessian(f) = \\lambda Hessian(g)',
                ],
                'correct' => 1,
                'explain' => 'Gradients must be parallel so there is no feasible direction that increases f.',
                'xp' => 14,
            ],
            [
                'id' => 'lm3',
                'prompt' => 'Geometrically, \\nabla f = \\lambda \\nabla g means…',
                'math' => null,
                'choices' => [
                    'the level curves of f and g are tangent',
                    'f and g are orthogonal polynomials',
                    'the constraint surface has zero curvature',
                    'f is constant everywhere',
                ],
                'correct' => 0,
                'explain' => 'Shared normals imply the contours touch; that is the first-order necessary condition.',
                'xp' => 12,
            ],
            [
                'id' => 'lm4',
                'prompt' => 'Maximize f(x,y)=x+y on x^2+y^2=1. A correct Lagrange setup is…',
                'math' => 'f(x,y)=x+y,\\quad g(x,y)=x^2+y^2-1',
                'choices' => [
                    '\\nabla f=(1,1), \\nabla g=(2x,2y), plus x^2+y^2=1',
                    '\\nabla f=(x,y), \\nabla g=(1,1), plus x+y=1',
                    'only solve x+y=1 with no gradients',
                    'set f=g and ignore \\lambda',
                ],
                'correct' => 0,
                'explain' => 'Equate (1,1)=\\lambda(2x,2y) and keep the circle constraint.',
                'xp' => 16,
            ],
            [
                'id' => 'lm5',
                'prompt' => 'For f=x+y on the unit circle, the maximum value is…',
                'math' => null,
                'choices' => [
                    '0',
                    '1',
                    '\\sqrt{2}',
                    '2',
                ],
                'correct' => 2,
                'explain' => 'From (1,1)=\\lambda(2x,2y) one gets x=y, so 2x^2=1 and f=\\sqrt{2} at the outer point.',
                'xp' => 16,
            ],
            [
                'id' => 'lm6',
                'prompt' => 'The multiplier \\lambda often represents…',
                'math' => null,
                'choices' => [
                    'the volume enclosed by g=c',
                    'how fast the optimal f changes if the constraint constant c moves',
                    'the determinant of the Jacobian of g',
                    'a Lagrange remainder in Taylor series',
                ],
                'correct' => 1,
                'explain' => 'Sensitivity: df*/dc relates to \\lambda for many standard setups.',
                'xp' => 12,
            ],
            [
                'id' => 'lm7',
                'prompt' => 'A regularity assumption usually needed is…',
                'math' => null,
                'choices' => [
                    'f must be linear',
                    '\\nabla g \\neq 0 at the point (constraint qualification)',
                    'g must be a polynomial of degree 2',
                    'the domain must be discrete',
                ],
                'correct' => 1,
                'explain' => 'If \\nabla g=0 the parallel-gradient picture can fail; those points need separate checks.',
                'xp' => 14,
            ],
            [
                'id' => 'lm8',
                'prompt' => 'With two constraints g=c and h=d in R^3, the condition becomes…',
                'math' => '\\nabla f = \\lambda \\nabla g + \\mu \\nabla h',
                'choices' => [
                    '\\nabla f must vanish alone',
                    '\\nabla f lies in the span of \\nabla g and \\nabla h',
                    'only \\lambda is used; \\mu is always zero',
                    'f=g+h',
                ],
                'correct' => 1,
                'explain' => 'Two multipliers appear; \\nabla f is a linear combination of the constraint gradients.',
                'xp' => 14,
            ],
        ];
    }

    public static function publicQuestions($lessonId)
    {
        $out = [];
        foreach (self::lessonQuestions($lessonId) as $q) {
            $out[] = [
                'id' => $q['id'],
                'prompt' => $q['prompt'],
                'math' => $q['math'],
                'choices' => $q['choices'],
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
     * @return array{ok:bool,correct?:bool,xpGained?:int,progress?:array,explain?:string,error?:string}
     */
    public static function answer($userId, $lessonId, $questionId, $choice)
    {
        $meta = self::lessonMeta($lessonId);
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
            'explain' => $q['explain'],
            'progress' => self::progressFor($userId, $lessonId),
            'friends' => self::friendsBoard($userId, $lessonId),
        ];
    }
}
