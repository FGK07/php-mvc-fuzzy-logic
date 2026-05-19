<?php /** @var \stdClass $model */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Fuzzy Logic</title>
    <link href="/assets/css/output.css" rel="stylesheet">
</head>
<body class="bg-slate-100 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Hasil Fuzzy Logic</h1>
            <p class="text-slate-500 mt-1">Rata-rata nilai dan klasifikasi tiap siswa</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-5 py-3">Absen</th>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3 text-center">Rata-rata</th>
                        <th class="px-5 py-3 text-center">Hasil Fuzzy</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($model->hasil as $item): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3 text-slate-500"><?= htmlspecialchars($item->absen) ?></td>
                            <td class="px-5 py-3 font-medium text-slate-800"><?= htmlspecialchars($item->nama) ?></td>
                            <td class="px-5 py-3 text-center text-slate-700"><?= number_format($item->rata_rata, 2) ?></td>
                            <td class="px-5 py-3 text-center">
                                <?php
                                    $badge = match($item->fuzzy_result) {
                                        'Baik'   => 'bg-green-100 text-green-700',
                                        'Sedang' => 'bg-yellow-100 text-yellow-700',
                                        default  => 'bg-red-100 text-red-700',
                                    };
                                ?>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $badge ?>">
                                    <?= htmlspecialchars($item->fuzzy_result) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>