<?php

namespace Modules\Projects\Repositories;

use App\Models\Gapres;
use App\Models\Projects;
use App\Models\Trasa;
use App\Models\Zatpol;
use App\Models\Raspres;
use App\Services\Responses\ResponseError;
use Illuminate\Support\Facades\DB;

class Controls
{
    protected ?string $classPath;
    public function __construct()
    {
        $this->classPath = __DIR__ . '/' . class_basename(__CLASS__) . '.php';
    }

    public function kongras(int $projectId): array
    {
        $rows = Gapres::with(['trasa.tower', 'trasa.trafo'])
            ->where('id_project', $projectId)
            ->orderBy('br_stolb', 'asc')
            ->get()
            ->values();

        if ($rows->isEmpty()) {
            return [
                'status' => 'error',
                'method' => 'kongras(int $projectId)',
                'path' =>  $this->classPath,
                'message' => "Грешка во влезните податоци, табелата Gapres е празна",
            ];
        }

        $brMinst = (int) ($rows->first()->br_stolb ?? 0);
        $brMaxst = (int) ($rows->last()->br_stolb ?? 0);

        $errors = [];

        foreach ($rows as $index => $row) {
            $procGv  = (float) ($row->proc_gv ?? 0);
            $grrVprk = (float) ($row->grr_vprk ?? 0);
            $stolAg1 = (int) ($row->stol_ag1 ?? 0);
            $brStolb = (int) ($row->br_stolb ?? 0);

            $isError =
                $procGv > 100 ||
                (
                    $grrVprk < 0 &&
                    $stolAg1 === 0 &&
                    $brStolb > $brMinst &&
                    $brStolb < $brMaxst
                );

            if ($isError) {
                $startTrasa = $row->trasa ?? null;

                // следен запис = крај на распонот
                $nextRow = $rows[$index + 1] ?? null;
                $endTrasa = $nextRow?->trasa;

                $errors[] = [


                    'raspon_br' => $brStolb . '-' . ($nextRow->br_stolb ?? $brStolb),

                    'start' => [
                        'br_stolb'   => (int) ($row->br_stolb ?? 0),
                        'id_trasa'   => (int) ($row->id_trasa ?? 0),
                        'stac_t'     => (float) ($startTrasa->stac_t ?? $row->stac_t ?? 0),
                        'tower_name' => $startTrasa ? (optional($startTrasa->tower)->name ?? optional($startTrasa->trafo)->ime ?? '') : '',
                    ],

                    'end' => [
                        'br_stolb'   => (int) ($nextRow->br_stolb ?? 0),
                        'id_trasa'   => (int) ($nextRow->id_trasa ?? 0),
                        'stac_t'     => (float) ($endTrasa->stac_t ?? $nextRow->stac_t ?? 0),
                        'tower_name' => $endTrasa ? (optional($endTrasa->tower)->name ?? optional($endTrasa->tower)->ime ?? '') : '',
                    ],

                    'proc_gv'    => $procGv,
                    'grr_vprk'   => $grrVprk,

                ];
            }
        }

        return [
            'status' => 'success',
            'count' => count($errors),
            'items' => $errors,
        ];
    }
    public function konelras(int $projectId): array
    {
        $project = Projects::find($projectId);

        $rows = Gapres::with(['trasa.tower', 'trasa.trafo'])
            ->where('id_project', $projectId)
            ->orderBy('stac_t', 'asc')
            ->get()
            ->values();


        if ($rows->count() < 2) {
            return [
                'status' => 'error',
                'method' => 'konelras(int $projectId)',
                'path' =>  $this->classPath,
                'message' => "Грешка во влезните податоци, табелата Gapres има помалку од два записа",
            ];
        }
        $hasGroundWire = !empty($project->id_ground_wires);

        $errors = [];

        for ($i = 0; $i < $rows->count() - 1; $i++) {
            $current = $rows[$i];
            $next    = $rows[$i + 1];

            $stacT  = (float) ($current->stac_t ?? 0);
            $raspon = (float) ($current->raspon ?? 0);

            $brStart = (int) ($current->br_stolb ?? 0);
            $brEnd   = (int) ($next->br_stolb ?? 0);


            $elrP2 = (float) ($current->elr_pro2 ?? 0);
            $elrZ2 = (float) ($current->elr_zaj2 ?? 0);

            $elrP1 = (float) ($next->elr_pro1 ?? 0);
            $elrZ1 = (float) ($next->elr_zaj1 ?? 0);

            // електричен распон меѓу два соседни столба
            $elRap = ($elrP2 + $elrP1) / 2;
            $elRaz = ($elrZ2 + $elrZ1) / 2;

            $isError = !$hasGroundWire
                ? ($elRap < $raspon)
                : ($elRap < $raspon || $elRaz < $raspon);

            if ($isError) {
                $startTrasa = $current->trasa;
                $endTrasa   = $next->trasa;

                $problem = [];

                if ($elRap < $raspon) {
                    $problem[] = 'Проводник';
                }

                if ($hasGroundWire && $elRaz < $raspon) {
                    $problem[] = 'Заштитно јаже';
                }

                $errors[] = [
                    'raspon_br' => $brStart . '-' . $brEnd,
                    'raspon'      => $raspon,


                    'start' => [
                        'br_stolb'   => $brStart,
                        'id_trasa'   => (int) ($current->id_trasa ?? 0),
                        'stac_t'     => (float) ($startTrasa->stac_t ?? $stacT),
                        'tower_name' => $startTrasa ? (optional($startTrasa->tower)->name ?? optional($startTrasa->trafo)->ime ?? '') : '',
                    ],

                    'end' => [
                        'br_stolb'   => $brEnd,
                        'id_trasa'   => (int) ($next->id_trasa ?? 0),
                        'stac_t'     => (float) ($endTrasa->stac_t ?? $next->stac_t ?? 0),
                        'tower_name' => $endTrasa ? (optional($endTrasa->tower)->name ?? optional($endTrasa->tower)->ime ?? '') : '',
                    ],

                    'el_raspro'   => $elRap,
                    'el_raszaj'   => $hasGroundWire ? $elRaz : null,
                    'has_zaj'     => $hasGroundWire,
                    'problem'     => implode(', ', $problem),

                ];
            }
        }

        return [
            'status' => 'success',
            'count' => count($errors),
            'items' => $errors,
        ];
    }


    public function konsrras(int $projectId): array
    {
        $rows = Gapres::with(['trasa.tower', 'trasa.trafo'])
            ->where('id_project', $projectId)
            ->orderBy('br_stolb', 'asc')
            ->get()
            ->values();

        if ($rows->isEmpty()) {
            return [
                'status' => 'error',
                'method' => 'konsrras(int $projectId)',
                'path' =>  $this->classPath,
                'message' => "Грешка во влезните податоци, табелата Gapres е празна",
            ];
        }

        $errors = [];

        foreach ($rows as $index => $row) {

            $brStolb = (int) ($row->br_stolb ?? 0);
            $sreRas = (float) ($row->sre_ras ?? 0);
            $srRasSt = (float) ($row->s_ra_st ?? 0);

            // Оригинална DOS формула
            $srRaz = abs($srRasSt) - abs($sreRas);

            $isError = $srRaz < 0 && $srRasSt != 0;

            if ($isError) {

                $startTrasa = $row->trasa;
                $nextRow = $rows[$index + 1] ?? null;
                $endTrasa = $nextRow?->trasa;

                $errors[] = [

                    'br_stolb' => $brStolb,
                    'raspon_br' => $brStolb . '-' . ($nextRow->br_stolb ?? $brStolb),
                    'start' => [
                        'br_stolb' => $brStolb,
                        'id_trasa' => (int) ($row->id_trasa ?? 0),
                        'stac_t' => (float) ($startTrasa->stac_t ?? $row->stac_t ?? 0),
                        'tower_name' => $startTrasa ? (optional($startTrasa->tower)->name ?? optional($startTrasa->trafo)->ime ?? '') : '',
                    ],
                    'end' => [
                        'br_stolb' => (int) ($nextRow->br_stolb ?? 0),
                        'id_trasa' => (int) ($nextRow->id_trasa ?? 0),
                        'stac_t' => (float) ($endTrasa->stac_t ?? $nextRow->stac_t ?? 0),
                        'tower_name' => $endTrasa ? (optional($endTrasa->tower)->name ?? optional($endTrasa->trafo)->ime ?? '') : '',
                    ],
                    'sr_raspon' => $sreRas,
                    'sr_ras_st' => $srRasSt,
                    'sr_razlik' => $srRaz,
                ];
            }
        }

        return [
            'status' => 'success',
            'count' => count($errors),
            'items' => $errors,
        ];
    }


    public function konagot(int $projectId): array
    {
        $project = Projects::with(['voltages', 'conductors',])->findOrFail($projectId);

        $gapres = Gapres::with(['trasa.tower', 'trasa.trafo'])
            ->where('id_project', $projectId)
            ->orderBy('br_stolb', 'asc')
            ->get()
            ->values();

        if ($gapres->isEmpty()) {
            return [
                'status' => 'error',
                'method' => 'konagot(int $projectId)',
                'path' =>  $this->classPath,
                'message' => "Грешка во влезните податоци, табелата Gapres е празна",
            ];
        }


        $zatpol = Zatpol::where('id_project', $projectId)
            ->orderBy('stac_po', 'asc')
            ->get()
            ->values();

        if ($zatpol->isEmpty()) {
            return [
                'status' => 'error',
                'method' => 'konagot(int $projectId)',
                'path' =>  $this->classPath,
                'message' => "Грешка во влезните податоци, табелата Zatpol е празна",
            ];
        }

        $angleData = [];
        $angleErrors = [];
        $bridgeData = [];
        $bridgeErrors = [];

        $nomNap = (float) ($project->voltages?->title ?? 0);
        $preseP = (float) ($project->conductors?->cross_section ?? 0);
        $masaP = (float) ($project->conductors?->mass ?? 0);
        $dijamP = (float) ($project->conductors?->diameter ?? 0);
        $brojPs = (int) ($project->num_cond_systems ?? 1);

        $izoTied = match ((int) $project->id_insulator_chain) {
            1 => 'STAK',
            2 => 'PORC',
            3 => 'SILK',
            default => null,
        };

        // DOS табела на сигурносни растојанија

        [$dSig1, $dSig2, $dlaMost] = match (true) {
            $nomNap > 1 && $nomNap <= 10 => [0.10, 0.07, 0.40],
            $nomNap <= 20 && $nomNap > 10 => [0.20, 0.07, 0.50],
            $nomNap <= 35 && $nomNap > 20 => [0.30, 0.10, 0.70],
            $nomNap <= 110 && $nomNap > 35 => [0.80, 0.30, 1.50],
            $nomNap <= 220 && $nomNap > 110 => [1.55, 0.55, 2.20],
            $nomNap <= 400 && $nomNap > 220 => [2.70, 0.90, 3.50],
            default => throw new \InvalidArgumentException(
                'Unsupported voltage: ' . $nomNap
            ),
        };
//dd($gapres);
        foreach ($gapres as $index => $g) {

            $trasa = $g->trasa;



            if (!$trasa) {
            return [
                'status' => 'error',
                'method' => 'konagot(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Не може да се најде запис од табелата Trasa за Gapres ID: {$g->id}",
            ];
        }
            $tower = $trasa->tower;
            $insulator1 = $trasa->insulator1;
            $insulator2 = $trasa->insulator2;

            $stBr = (int) $g->br_stolb;
            $idTrasa = (int) $g->id_trasa;
            $stacSto = (float) $g->stac_t;

            $agoTra = (float) ($trasa->agol_tr ?? 0);
            $stoNap = (float) ($tower?->voltage ?? 0);
            $stoAg = (float) ($tower?->angle ?? 0);
            $stoVis = (float) ($tower?->vis ?? 0);
            $stoMhr = (float) ($tower?->mhr ?? 0);

            $izTip = (string) ($insulator1?->type ?? '');
            $izoM = (float) ($insulator1?->mass ?? 0);
            $izoD = (float) ($insulator1?->length ?? 0);
            $izoD1 = $izoD;
            $izoD2 = (float) ($insulator2?->length ?? 0);

            $isSupport = (int) ($insulator1?->support_insulator ?? 0) === 1;


            // Лево затезно поле
            $zA = $zatpol->first(
                fn ($z) =>
                    (float) $z->stac_po < $stacSto
                    && (float) $z->stac_kr >= $stacSto
            );


            // Десно затезно поле
            $zB = $zatpol->first(
                fn ($z) =>
                    (float) $z->stac_po <= $stacSto
                    && (float) $z->stac_kr > $stacSto
            );

            $zA ??= $zB;
            $zB ??= $zA;

            if (!$zA || !$zB) {
                return [
                    'status' => 'error',
                    'method' => 'konagot(int $projectId)',
                    'path' =>  $this->classPath,
                    'message' => "Не може да се најде затезно поле (Zatpol) за столбот:  {$stBr}",
                ];
            }

            $pritVe1 = (float) $zA->priv;
            $pritVe2 = (float) $zB->priv;
            $nap401 = (float) $zA->napreg7_p;
            $nap402 = (float) $zB->napreg7_p;
            $tovp = (float) $zA->tovpro;

            $grVp = (float) ($g->grr_vpro ?? 0);
            $sreR = (float) ($g->sre_ras ?? 0);

            $ras1 = $index > 0 ? (float) $gapres[$index - 1]->raspon : 0.0;
            $ras2 = (float) ($g->raspon ?? 0);
            $totR1 = $index > 0 ? (float) $gapres[$index - 1]->ras_totp : 0.0;
            $totR2 = (float) ($g->ras_totp ?? 0);

            // =========================================
            // 1. Контрола на изолаторски вериги
            // =========================================

            if (!$isSupport && $stoAg <= 0 && $stoNap > 0 && !in_array($izTip, ['ENpot', 'DNpot'], true)) {

                if ($izoD <= 0) {

                    // "Invalid insulator length at tower {$stBr}"
                    return [
                        'status' => 'error',
                        'method' => 'konagot(int $projectId)',
                        'path' =>  $this->classPath,
                        'message' => "Грешна должина на изолатор за столбот:  {$stBr}",
                    ];
                }

                $agPom = 0.0;

                if ($brojPs === 1) {

                    if ($nomNap <= 35) {

                        $agPom = match ($izoTied) {
                            'STAK', 'PORC' => 2.0,
                            'SILK' => 2.78,
                            default => 0.0,
                        };

                    } elseif ($nomNap == 110) {

                        if ($izoTied === 'STAK') {
                            $agPom = 3.28;
                        }

                        if (in_array($izTip, ['DNm', 'DNPm'], true)) {
                            $agPom = 6.76;
                        }
                    }

                } else {

                    $agPom = $this->atanD(0.25 / $izoD);

                }

                // Без insulators.sifra

                $koIz = str_starts_with($izTip, 'E') ? 0.1 : 0.2;

                $agKrit1 = $this->acosD($dSig1 / $izoD) - $agPom;
                $agKrit2 = $this->acosD($dSig2 / $izoD) - $agPom;
                $agKrit4 = ($stoMhr - $dSig1) > $izoD ? $this->acosD($dSig1 / $izoD) - $agPom : $this->asinD(($stoMhr - $dSig1) / $izoD) - $agPom;
                $agKrit3 = ($stoMhr - $dSig2) > $izoD ? $this->acosD($dSig2 / $izoD) - $agPom : $this->asinD(($stoMhr - $dSig2) / $izoD) - $agPom;
                $agKr1 = min($agKrit1, $agKrit4);
                $agKr2 = min($agKrit2, $agKrit3);
                $denominator = $grVp * $preseP * $brojPs * $tovp + 0.5 * $izoM;
                $factor1 = $brojPs === 1 ? 0.15 : 0.15 * 0.5;
                $factor2 = $brojPs === 1 ? 0.7 : 0.5;
                $wind1 = $factor1 * $pritVe1 * $brojPs * $dijamP * 0.001 * $sreR + 0.5 * $pritVe1 * $koIz * $izoD;
                $wind2 = $factor2 * $pritVe1 * $brojPs * $dijamP * 0.001 * $sreR + 0.5 * $pritVe1 * $koIz * $izoD;
                $agOtkl1 = $this->atanD($this->safeDiv($wind1, $denominator));
                $agOtkl2 = $this->atanD($this->safeDiv($wind2, $denominator));

                $agOt1 = min($agOtkl1, 80.0);
                $agOt2 = min($agOtkl2, 85.0);

                // Го зачувуваме DOS условот за zab_ot1

                $zabOt1 = $agOtkl1 > $agKrit1;
                $zabOt2 = $agOt2 > $agKr2;

                $teTeg = 0.0;

                if ($zabOt2) {
                    $tanKrit = tan(deg2rad($agKrit2));
                    $teTeg = abs(($this->safeDiv($sreR * $pritVe1 * $brojPs * $dijamP * 0.001 + 0.5 * $pritVe1 * $koIz * $izoD, $tanKrit) - $denominator) / 0.981);
                }

                $item = [
                    'br_stolb' => $stBr,
                    'id_trasa' => $idTrasa,
                    'stac_t' => $stacSto,
                    'tower_name' => $tower?->type ?? '',
                    'agol_kr1' => $agKr1,
                    'agol_ot1' => $agOt1,
                    'zab_ot1' => $zabOt1,
                    'agol_kr2' => $agKr2,
                    'agol_ot2' => $agOt2,
                    'zab_ot2' => $zabOt2,
                    'tez_teg' => $teTeg,
                ];

                $angleData[] = $item;

                // Финалниот DOS LOCATE користи зачувани агли

                if ($agOt1 > $agKr1 || $agOt2 > $agKr2) {
                    $angleErrors[] = $item;
                }
            }

            // =========================================
            // 2. Контрола на струјни мостови
            // =========================================

            if (!$isSupport && ($stoAg > 0 || $stoNap == 0)) {

                if ($masaP <= 0) {

                    return [
                        'status' => 'error',
                        'method' => 'konagot(int $projectId)',
                        'path' =>  $this->classPath,
                        'message' => "Грешна величина за маса на проводникот",
                    ];

                }

                $bridgeAngle = function (
                    float $ras,
                    float $wind,
                    float $height
                ) use ($masaP): float {

                    $factor = $ras < 200
                        ? 0.75
                        : 0.45 + 60 / $ras;

                    return $this->atanD(
                        $factor * 0.58
                        * (10 * $wind + 3 * $height)
                        / (0.981 * $masaP)
                    );
                };

                $agOtr1 = $bridgeAngle($ras1, $pritVe1, $stoVis);
                $agOtr2 = $bridgeAngle($ras2, $pritVe2, $stoVis);
                $agOtr = ($agOtr1 + $agOtr2) / 2;
                $dsigH1 = $izoD1 * $this->sinD($agoTra / 2);
                $dsigH2 = $izoD2 * $this->sinD($agoTra / 2);
                $dsigH = ($dsigH1 + $dsigH2) / 2;
                $fpOt1 = $this->safeDiv($izoD1 * $tovp * ($totR1 - $izoD1), 2 * $nap401);
                $fpOt2 = $this->safeDiv($izoD2 * $tovp * ($totR2 - $izoD2), 2 * $nap402);
                $fpOt = ($fpOt1 + $fpOt2) / 2;
                $dotkH = $fpOt * $this->sinD($agOtr);
                $rastSig = $stoMhr - ($dsigH + $dotkH + ($dlaMost - $fpOt) * $this->sinD(30));

                $bridgeData[] = [
                    'br_stolb' => $stBr,
                    'id_trasa' => $idTrasa,
                    'stac_t' => $stacSto,
                    'tower_name' => $tower?->type ?? '',
                    'agol_tr' => $agoTra,
                    'sig_rh1' => $dsigH,
                    'sig_rv2' => $fpOt,
                    'agol_pr' => $agOtr,
                    'sig_rh2' => $dotkH,
                    'ras_pres' => $rastSig,
                    'ras_sig2' => $dSig2,
                    'zab_ras' => false,
                ];
            }
        }

        // DOS ги исклучува првиот и последниот
        // запис од проверката на струјните мостови.

        $last = count($bridgeData) - 1;

        foreach ($bridgeData as $index => &$item) {

            if ($index === 0 || $index === $last) {

                $item['ras_pres'] = 0.0;
                $item['ras_sig2'] = 0.0;

                continue;
            }

            $item['zab_ras'] =
                $item['ras_pres'] < $item['ras_sig2'];

            if ($item['zab_ras']) {
                $bridgeErrors[] = $item;
            }
        }

        unset($item);

        return [
            'status' => 'success',
            'count' => count($angleErrors) + count($bridgeErrors),

            'angles' => [
                'count' => count($angleErrors),
                'items' => $angleErrors,
                'data' => $angleData,
            ],

            'bridges' => [
                'count' => count($bridgeErrors),
                'items' => $bridgeErrors,
                'data' => $bridgeData,
            ],
        ];
    }
    public function konvis(int $projectId): array
    {
        $project = Projects::with(['conductors'])->findOrFail($projectId);

        $trasa = Trasa::where('id_project', $projectId)
            ->orderBy('stac_t')
            ->get()
            ->values();

        $gapres = Gapres::where('id_project', $projectId)
            ->orderBy('stac_t')
            ->get()
            ->values();

        $raspres = Raspres::where('id_project', $projectId)
            ->orderBy('stac_t')
            ->get()
            ->values();

        $zatpol = Zatpol::where('id_project', $projectId)
            ->orderBy('stac_kr')
            ->get()
            ->values();

        $errors = [];

        if ($trasa->count() < 2 ) {
            return [
                'status' => 'error',
                'method' => 'konvis(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Не е добро дефинирана трасата. Има помалку од две точки.",
            ];
        }

        if ( $gapres->count() < 2) {
            return [
                'status' => 'error',
                'method' => 'konvis(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Табелата Gapres има помалку од два записа.",
            ];
        }

        if ($project->minimum_safety_clearance === null) {

            return [
                'status' => 'error',
                'method' => 'konvis(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Не е внесена минималната сигурносна висина.",
            ];

        }

        if (!$project->conductors) {

            return [
                'status' => 'error',
                'method' => 'konvis(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Не е одбран спроводникот во проектот.",
            ];

        }

        $sigVisP1 = (float) $project->minimum_safety_clearance;

        $nadTemp1 = $project->overtemperature !== null
            ? (int) $project->overtemperature
            : null;

        $hasGround = (int) ($project->num_ground_wires ?? 0) > 0;

        $proMod = (float) $project->conductors->model;
        $proTem = (float) $project->conductors->temp_exp_coeff;

        if ($nadTemp1 !== null
            && $nadTemp1 > 40
            && !in_array($nadTemp1, [50, 60, 70, 80, 90, 100], true)
        ) {
            return [
                'status' => 'error',
                'method' => 'konvis(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Неподдржана надтемпература {$nadTemp1}",
            ];

        }

        // Подготовка на напрегањата само еднаш за секое затезно поле
        $tensionsCache = [];

        if ($nadTemp1 !== null && $nadTemp1 > 40) {
            foreach ($zatpol as $z) {
                $tensionsCache[$z->id] = $this->calculateAdditionalTensions(
                    $z,
                    $proMod,
                    $proTem
                );
            }
        }

        $stacMini = (float) $trasa->first()->stac_t;
        $stacMaxi = (float) $trasa->last()->stac_t;

        $trasaIndex = 1;
        $gapresIndex = 1;

        // DOS: stac_me = stac_mini; stac_me = stac_me + 1
        for (
            $stacMe = $stacMini;
            $stacMe <= $stacMaxi;
            $stacMe += 1.0
        ) {

            /*
             * 1. Интерполација на котата на теренот
             */

            while (
                $trasaIndex < $trasa->count() - 1
                && (float) $trasa[$trasaIndex]->stac_t < $stacMe
            ) {
                $trasaIndex++;
            }

            $t1 = $trasa[$trasaIndex - 1];
            $t2 = $trasa[$trasaIndex];

            $stac1 = (float) $t1->stac_t;
            $stac2 = (float) $t2->stac_t;

            if ($stac2 <= $stac1) {
                return [
                    'status' => 'error',
                    'method' => 'konvis(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Невалидни стационажи во Trasa: {$stac1} - {$stac2}.",
                ];
            }

            $kotaMe = (float) $t1->kota_t
                + (
                    ((float) $t2->kota_t - (float) $t1->kota_t)
                    * ($stacMe - $stac1)
                    / ($stac2 - $stac1)
                );

            /*
             * 2. Наоѓање на распонот помеѓу два столба
             */

            while (
                $gapresIndex < $gapres->count() - 1
                && (float) $gapres[$gapresIndex]->stac_t < $stacMe
            ) {
                $gapresIndex++;
            }

            $g1 = $gapres[$gapresIndex - 1];
            $g2 = $gapres[$gapresIndex];

            $stacSt1 = (float) $g1->stac_t;
            $stacSt2 = (float) $g2->stac_t;

            $spanLength = $stacSt2 - $stacSt1;

            if ($spanLength <= 0) {
                return [
                    'status' => 'error',
                    'method' => 'konvis(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Невалиден распон {$stacSt1} - {$stacSt2}.",
                ];
            }

            /*
             * 3. Raspres за почетниот столб
             */

            $r = $raspres->first(
                fn ($row) =>
                    abs((float) $row->stac_t - $stacSt1) < 0.000001
            );

            if (!$r) {

                return [
                    'status' => 'error',
                    'method' => 'konvis(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Недостасува запис во Raspres за стационажа {$stacSt1}.",
                ];
            }

            $rasp = (float) $r->raspon;
            $virp = (float) $r->vr_pro;
            $virz = (float) $r->vr_zaj;

            if ($rasp <= 0) {

                return [
                    'status' => 'error',
                    'method' => 'konvis(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Невалиден raspon за стационажа {$stacSt1}.",
                ];

            }

            /*
             * 4. Затезно поле
             */

            $z = $zatpol->first(
                fn ($row) =>
                    (float) $row->stac_po <= $stacMe
                    && (float) $row->stac_kr >= $stacMe
            );

            if (!$z) {

                return [
                    'status' => 'error',
                    'method' => 'konvis(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Не е пронајдено затезно поле за {$stacMe}.",
                ];
            }

            $tovp = (float) $z->tovpro;
            $tovp1 = (float) $z->tovpro_1;
            $tovz = (float) $z->tovzaj;

            $napPr1 = (float) $z->napreg8_p;
            $napPr2 = (float) $z->napreg7_p;
            $napZj = (float) $z->napreg1_z;

            /*
             * 5. Надтемпература
             */

            if ($nadTemp1 !== null && $nadTemp1 > 40) {
                $napPr2 = $tensionsCache[$z->id][$nadTemp1];
            }

            if ($napPr1 <= 0 || $napPr2 <= 0) {

                return [
                    'status' => 'error',
                    'method' => 'konvis(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Невалидно напрегање за стационажа {$stacMe}.",
                ];
            }

            /*
             * 6. Пресметка на висината на спроводникот
             */

            $x = $stacMe - $stacSt1;

            $kotaOp1 = (float) $g1->kota_pro;
            $kotaOp2 = (float) $g2->kota_pro;

            $linePro = $kotaOp1
                + ($kotaOp2 - $kotaOp1) * $x / $spanLength;

            $factorPro = $rasp / sqrt($rasp ** 2 + $virp ** 2);

            // Прва состојба
            $visPro1 = $linePro
                - (
                    $x * ($rasp - $x) * $tovp1
                ) / (
                    2 * $napPr1 * $factorPro
                )
                - $kotaMe;

            // Втора состојба
            $visPro2 = $linePro
                - (
                    $x * ($rasp - $x) * $tovp
                ) / (
                    2 * $napPr2 * $factorPro
                )
                - $kotaMe;

            $minvisP = min($visPro1, $visPro2);

            /*
             * 7. Висина на заштитното јаже
             */

            $visZaj = 0.0;

            if ($hasGround) {

                if ($napZj <= 0) {
                    return [
                        'status' => 'error',
                        'method' => 'konvis(int $projectId)',
                        'path' =>  $this->classPath,
                        //"Missing Trasa for Gapres ID {$g->id}",
                        'message' => "Невалидно напрегање на заштитното јаже.",
                    ];
                }

                $kotaOz1 = (float) $g1->kota_zaj;
                $kotaOz2 = (float) $g2->kota_zaj;

                $lineZaj = $kotaOz1
                    + ($kotaOz2 - $kotaOz1) * $x / $spanLength;

                $factorZaj = $rasp / sqrt($rasp ** 2 + $virz ** 2);

                $visZaj = $lineZaj
                    - (
                        $x * ($rasp - $x) * $tovz
                    ) / (
                        2 * $napZj * $factorZaj
                    )
                    - $kotaMe;
            }

            /*
             * 8. Контрола на минималната сигурносна висина
             */

            if ($minvisP < $sigVisP1) {

                $errors[] = [
                    'br_raspon' => $g1->br_stolb . '-' . $g2->br_stolb,
                    'stac_ter' => $stacMe,
                    'kota_ter' => $kotaMe,
                    'visina_p' => $minvisP,
                    'visina_zj' => $visZaj,
                    'razlika_v' => $sigVisP1 - $minvisP,
                    'vis_pro1' => $visPro1,
                    'vis_pro2' => $visPro2,
                ];
            }
        }

        return [
            'status' => 'success',
            'count' => count($errors),
            'items' => $errors,
        ];
    }
    public function konsili(int $projectId): array
    {
        $project = Projects::with([
            'voltages',
            'conductors',
            'groundWires',
        ])->findOrFail($projectId);

        $gapres = Gapres::with([
            'trasa.tower.towerA',
            'trasa.trafo',
            'trasa.insulator1',
            'trasa.insulator2',
        ])
            ->where('id_project', $projectId)
            ->orderBy('br_stolb', 'asc')
            ->get()
            ->values();

        $zatpol = Zatpol::where('id_project', $projectId)
            ->orderBy('stac_kr', 'asc')
            ->get()
            ->values();

        $errors = [];

        // =====================================================
        // Основни параметри на далноводот
        // =====================================================

        $nomNap = (float) ($project->voltages?->title ?? 0);

        $preseP = (float) ($project->conductors?->cross_section ?? 0);
        $dijamP = (float) ($project->conductors?->diameter ?? 0);
        $brojPs = (int) ($project->num_cond_systems ?? 1);
        $hasGround = (int) ($project->num_ground_wires ?? 0) > 0;
        $preseZ = $hasGround ? (float) ($project->groundWires?->cross_section ?? 0) : 0.0;
        $dijamZ = $hasGround ? (float) ($project->groundWires?->diameter ?? 0) : 0.0;

        if ($nomNap <= 0 ) {

            return [
                'status' => 'error',
                'method' => 'konsili(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Невалидно дефиниран напон.",
            ];
        }
        if ( $preseP <= 0 || $dijamP <= 0 || $brojPs <= 0) {

            return [
                'status' => 'error',
                'method' => 'konsili(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Невалидни параметри за спроводник.",
            ];
        }
        if ($hasGround && ($preseZ <= 0 || $dijamZ <= 0)) {
            return [
                'status' => 'error',
                'method' => 'konsili(int $projectId)',
                'path' =>  $this->classPath,
                //"Missing Trasa for Gapres ID {$g->id}",
                'message' => "Невалидни параметри за заштитното јаже.",
            ];
        }

        // =====================================================
        // Контрола на секој столб
        // =====================================================

        foreach ($gapres as $index => $g) {

            $trasa = $g->trasa;

            if (!$trasa) {
                return [
                    'status' => 'error',
                    'method' => 'konsili(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Не може да се најде запис од табелата Trasa за Gapres ID: {$g->id}",
                ];
            }

            $tower = $trasa->tower;

            $stBr = (int) $g->br_stolb;
            $idTrasa = (int) $g->id_trasa;
            $stacSto = (float) $g->stac_t;

            $stoNap = (float) ($tower?->voltage ?? 0);
            $stoAg = (float) ($tower?->angle ?? 0);
            $agoTra = (float) ($trasa->agol_tr ?? 0);

            // DOS: IF sto_nap > 0
            if ($stoNap <= 0) {
                continue;
            }

            $towerA = $tower->towerA;

            if (!$towerA) {
                return [
                    'status' => 'error',
                    'method' => 'konsili(int $projectId)',
                    'path' =>  $this->classPath,
                    //"Missing Trasa for Gapres ID {$g->id}",
                    'message' => "Недостасува запис во TowerA столбот: {$stBr}",
                ];

            }

            // =================================================
            // Гравитациони и средни распони
            // =================================================

            $grLp = (float) ($g->grr_lpro ?? 0);
            $grDp = (float) ($g->grr_dpro ?? 0);
            $grVp = (float) ($g->grr_vpro ?? 0);

            $grLz = (float) ($g->grr_lzaj ?? 0);
            $grDz = (float) ($g->grr_dzaj ?? 0);
            $grVz = (float) ($g->grr_vzaj ?? 0);

            $sreR = (float) ($g->sre_ras ?? 0);

            // =================================================
            // Лево и десно затезно поле
            // =================================================

            $zA = $zatpol->first(
                fn ($z) =>
                    (int) $z->id_trasa_po < $idTrasa
                    && (int) $z->id_trasa_kr >= $idTrasa
            );

            $zB = $zatpol->first(
                fn ($z) =>
                    (int) $z->id_trasa_po === $idTrasa
            );

            $zA ??= $zB;
            $zB ??= $zA;

            if (!$zA || !$zB) {
                return [
                    'status' => 'error',
                    'method' => 'konsili(int $projectId)',
                    'path' =>  $this->classPath,
                    'message' => "Не може да се најде затезно поле (Zatpol) за столбот:  {$stBr}",
                ];

            }

            // =================================================
            // Оптоварувања и напрегања
            // =================================================

            $pritVe = (float) $zA->priv;

            $tovp = (float) $zA->tovpro;
            $tovp1 = (float) $zA->tovpro_1;
            $tovp1b = (float) $zB->tovpro_1;

            $naprmP = max(
                (float) $zA->napreg1_p,
                (float) $zA->napreg8_p
            );

            $tovz = $hasGround
                ? (float) $zA->tovzaj
                : 0.0;

            $tovz1 = $hasGround
                ? (float) $zA->tovzaj_1
                : 0.0;

            $tovz1b = $hasGround
                ? (float) $zB->tovzaj_1
                : 0.0;

            $naprmZ = $hasGround
                ? max(
                    (float) $zA->napreg1_z,
                    (float) $zA->napreg8_z
                )
                : 0.0;

            $knDta = (float) $zA->kndt;
            $knDtb = (float) $zB->kndt;

            // =================================================
            // Изолаторски вериги
            // =================================================

            $insulator1 = $trasa->insulator1;
            $insulator2 = $trasa->insulator2;

            $izoM = (float) ($insulator1?->mass ?? 0);
            $izoMdw = (float) ($insulator1?->masad ?? $izoM);

            $izoM2 = (float) ($insulator2?->mass ?? 0);
            $izoMd2w = (float) ($insulator2?->masad ?? $izoM2);

            $izTip2 = (string) ($insulator2?->type ?? '');

            // Оригинални DOS формули
            $izoMd = $izoMdw + $knDta * ($izoMdw - $izoM);

            $izoMd2 = $izoMd2w + $knDtb * ($izoMd2w - $izoM2);

            $sinHalf = sin(deg2rad($agoTra / 2));
            $cosHalf = cos(deg2rad($agoTra / 2));

            $forces = [];

            // =================================================
            // 1. АГОЛНО-ЗАТЕЗНИ СТОЛБОВИ
            // =================================================

            if ($stoAg > 0) {

                // Случај A
                $forces['vxa'] =
                    $brojPs * 2 * $preseP * $naprmP * $sinHalf;

                $forces['vza'] =
                    $brojPs * $preseP * $tovp1 * $grLp
                    + $brojPs * $preseP * $tovp1 * $grDp
                    + $izoMd + $izoMd2;

                $forces['zxa'] =
                    2 * $preseZ * $naprmZ * $sinHalf;

                $forces['zza'] =
                    $preseZ * $tovz1 * $grLz
                    + $preseZ * $tovz1b * $grDz;

                // Случај B
                $forces['vxb'] =
                    0.5 * $brojPs * 0.001 * $dijamP
                    * $pritVe * $sreR
                    + 4 * ($preseP * $naprmP * $sinHalf) / 3;

                $forces['vzb'] =
                    $brojPs * $preseP * $tovp * $grVp
                    + $izoM + $izoM2;

                $forces['zxb'] =
                    0.001 * $dijamZ * $pritVe * $sreR
                    + 4 * ($preseZ * $naprmZ * $sinHalf) / 3;

                $forces['zzb'] =
                    $preseZ * $tovz * $grVz;

                $forces['sxb'] = 2.6 * $pritVe;

                // Случај C
                $forces['vxc'] =
                    $brojPs * 4
                    * ($preseP * $naprmP * $sinHalf) / 3;

                $forces['vyc'] =
                    0.5 * $brojPs * 0.001 * $dijamP
                    * $pritVe * $sreR * $sinHalf;

                $forces['vzc'] =
                    $brojPs * $preseP * $tovp * $grVp
                    + $izoM + $izoM2;

                $forces['zxc'] =
                    4 * ($preseZ * $naprmZ * $sinHalf) / 3;

                $forces['zyc'] =
                    0.001 * $dijamZ * $pritVe
                    * $sreR * $sinHalf;

                $forces['zzc'] =
                    $preseZ * $tovz * $grVz;

                $forces['syc'] = 2.6 * $pritVe;

                // Случај O
                $forces['vxo'] =
                    $brojPs * 2
                    * ($preseP * $naprmP * $sinHalf) / 3;

                $forces['vzo'] =
                    $brojPs * $preseP * $tovp * $grVp
                    + $izoM + $izoM2;

                $forces['zxo'] =
                    2 * ($preseZ * $naprmZ * $sinHalf) / 3;

                $forces['zzo'] =
                    $preseZ * $tovz * $grVz;

                if ($izTip2 === '') {

                    $forces['vyo'] =
                        $brojPs * $naprmP * $preseP;

                    $forces['zyo'] =
                        $naprmZ * $preseZ;

                } else {

                    $forces['vyo'] =
                        $brojPs * 2
                        * $naprmP * $preseP * $cosHalf / 3;

                    $forces['zyo'] =
                        2 * $naprmZ * $preseZ * $cosHalf / 3;
                }

                // Дополнителни случаи за напон > 20 kV
                if ($nomNap > 20) {

                    // Случај A1
                    $forces['vxa1'] =
                        $brojPs * $preseP * $naprmP * $sinHalf;

                    $forces['vya1'] =
                        $brojPs * $preseP * $naprmP * $cosHalf;

                    $forces['vza1'] =
                        $brojPs * $preseP * $tovp1 * $grVp
                        + $izoMd + $izoMd2;

                    // Случај B1
                    $forces['vxb1'] =
                        $brojPs * 2
                        * $preseP * $naprmP * $sinHalf;

                    $forces['vzb1'] =
                        $brojPs * $preseP * $tovp1 * $grLp
                        + $brojPs * $preseP * $tovp1 * $grDp
                        + $izoMd + $izoMd2;

                    $forces['zxb1'] =
                        2 * $preseZ * $naprmZ * $sinHalf;

                    $forces['zzb1'] =
                        $preseZ * $tovz1 * $grLz
                        + $preseZ * $tovz1b * $grDz;

                    // Случај C2
                    $forces['zxc2'] =
                        $preseZ * $naprmZ * $sinHalf;

                    $forces['zyc2'] =
                        $preseZ * $naprmZ * $cosHalf;

                    $forces['zzc2'] =
                        $preseZ * $tovz1 * $grLz
                        + $preseZ * $tovz1b * $grDz;

                    // Случај D2
                    $forces['vxd2'] =
                        $brojPs * 2
                        * $preseP * $naprmP * $sinHalf;

                    $forces['vzd2'] =
                        $brojPs * $preseP * $tovp1 * $grLp
                        + $brojPs * $preseP * $tovp1b * $grDp
                        + $izoMd + $izoMd2;
                }

            } else {

                // =============================================
                // 2. НОСЕЧКИ СТОЛБОВИ
                // =============================================

                // Случај A
                $forces['vza'] =
                    $brojPs * $preseP * $tovp1 * $grVp
                    + $izoMd;

                $forces['zza'] =
                    $preseZ * $tovz1 * $grVz;

                // Случај B
                $forces['vxb'] =
                    0.5 * $brojPs * 0.001 * $dijamP
                    * $pritVe * $sreR;

                $forces['vzb'] =
                    $brojPs * $preseP * $tovp * $grVp
                    + $izoM;

                $forces['zxb'] =
                    0.001 * $dijamZ * $pritVe * $sreR;

                $forces['zzb'] =
                    $preseZ * $tovz * $grVz;

                $forces['sxb'] = 2.6 * $pritVe;

                // Случај C
                $forces['vyc'] =
                    0.5 * $brojPs * 0.25 * 0.001
                    * $dijamP * $pritVe * $sreR;

                $forces['vzc'] =
                    $brojPs * $preseP * $tovp * $grVp
                    + $izoM;

                $forces['zyc'] =
                    0.25 * 0.001 * $dijamZ
                    * $pritVe * $sreR;

                $forces['zzc'] =
                    $preseZ * $tovz * $grVz;

                $forces['syc'] = 2.6 * $pritVe;

                // Дополнителни случаи за напон > 20 kV
                if ($nomNap > 20) {

                    // Случај A1
                    $forces['vya1'] = $brojPs
                        * ($brojPs === 1 ? 0.5 : 0.25)
                        * $naprmP * $preseP;

                    $forces['vza1'] =
                        $brojPs * $preseP * $tovp1 * $grVp
                        + $izoMd;

                    // Случај B1
                    $forces['vzb1'] =
                        $brojPs * $preseP * $tovp1 * $grVp
                        + $izoMd;

                    $forces['zzb1'] =
                        $preseZ * $tovz1 * $grVz;

                    // Случај C2
                    $forces['zyc2'] =
                        0.5 * $naprmZ * $preseZ;

                    $forces['zzc2'] =
                        $preseZ * $tovz1 * $grVz;

                    // Случај D2
                    $forces['vzd2'] =
                        $brojPs * $preseP * $tovp1 * $grVp
                        + $izoMd;
                }
            }

            // =================================================
            // 3. Контрола на дозволените сили
            // =================================================

            $exceededForces = [];

            foreach ($forces as $key => $value) {

                // Без заштитно јаже не се контролираат Z силите
                if (!$hasGround && str_starts_with($key, 'z')) {
                    continue;
                }

                if ($towerA->{$key} === null) {

                    return [
                        'status' => 'error',
                        'method' => 'konsili(int $projectId)',
                        'path' =>  $this->classPath,
                        'message' => "Недостасуваат дозволени сили {$key}  за столбот:  {$stBr}",
                    ];
                }

                $calculated = (float) $value;
                $allowed = (float) $towerA->{$key};

                // Оригинален DOS услов, без ABS()
                if ($calculated > $allowed) {

                    $exceededForces[] = [
                        'force' => $key,
                        'calculated' => $calculated,
                        'allowed' => $allowed,
                        'difference' => $calculated - $allowed,
                        'percentage' => $allowed > 0
                            ? $calculated * 100 / $allowed
                            : null,
                    ];
                }
            }

            // =================================================
            // 4. Столб со пречекорени сили
            // =================================================

            if (!empty($exceededForces)) {

                $errors[] = [
                    'br_stolb' => $stBr,
                    'id_trasa' => $idTrasa,
                    'stac_t' => $stacSto,
                    'tower_name' => $tower->name ?? $tower->type ?? '',
                    'forces' => $exceededForces,
                ];
            }
        }

        return [
            'count' => count($errors),
            'items' => $errors,
        ];
    }
    private function calculateAdditionalTensions(Zatpol $z, float $proMod, float $proTem): array {

        $idRas = (float) $z->id_raspon;
        $kritRas = (float) $z->krit_ra_p;
        $napP = (float) $z->nap_pro;

        $tovp = (float) $z->tovpro;
        $tovp1 = (float) $z->tovpro_1;

        if ($napP <= 0 || $idRas <= 0 || $proMod <= 0) {

            return [
                'status' => 'error',
                'method' => 'calculateAdditionalTensions(Zatpol $z, float $proMod, float $proTem)',
                'path' =>  $this->classPath,
                'message' => "Невалидни параметри за пресметка на дополнителни тензии",
            ];
        }

        $N = ($tovp ** 2 * $idRas ** 2 * $proMod) / 24;

        $results = [];

        foreach ([15, 50, 60, 70, 80, 90, 100] as $temp) {

            if ($idRas > $kritRas) {

                $M = ($tovp1 ** 2 * $idRas ** 2 * $proMod)
                    / (24 * $napP ** 2)
                    + $proTem * $proMod * ($temp + 5)
                    - $napP;

            } else {

                $M = ($tovp ** 2 * $idRas ** 2 * $proMod)
                    / (24 * $napP ** 2)
                    + $proTem * $proMod * ($temp + 20)
                    - $napP;
            }

            $results[$temp] = $this->solveNapregNewton(
                $N,
                $M,
                0.1,
                0.001
            );
        }

        return $results;
    }
    private function solveNapregNewton(float $N, float $M, float $x0 = 0.5, float $del0 = 0.05): float
    {
        $x = max($x0, 1e-9);
        $del = $del0;

        $iter = 0;
        while (abs($del) > 1e-6 && $iter++ < 200) {

            $x2 = $x * $x;
            $x3 = $x2 * $x;

            if ($x2 < 1e-18 || $x3 < 1e-27) break;

            $num = ($N / $x2) - $x - $M;
            $den = (2.0 * $N / $x3) + 1.0;

            if (abs($den) < 1e-18) break;

            $del = $num / $den;
            $x += $del;

            if ($x <= 0) {
                $x = 1e-9;
                break;
            }
        }

        return $x;
    }

    private function sinD(float $v): float
    {
        return sin(deg2rad($v));
    }


    private function atanD(float $v): float
    {
        return rad2deg(atan($v));
    }


    private function acosD(float $v): float
    {
        if ($v < -1 || $v > 1) {

            throw new \DomainException('Invalid acos argument: ' . $v);
        }

        return rad2deg(acos($v));
    }


    private function asinD(float $v): float
    {
        if ($v < -1 || $v > 1) {
            throw new \DomainException('Invalid asin argument: ' . $v);
        }

        return rad2deg(asin($v));
    }


    private function safeDiv(float $a, float $b): float
    {
        if (abs($b) < 1.0e-12) {
            throw new \DomainException('Division by zero');
        }

        return $a / $b;
    }
}
