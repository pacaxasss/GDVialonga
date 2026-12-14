<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAuth();

function saveRosterDataFile(string $path, array $data): void {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $temporaryPath = tempnam(dirname($path), '.players-');
    if ($temporaryPath === false) {
        throw new RuntimeException('Não foi possível preparar a gravação dos plantéis.');
    }

    try {
        if (file_put_contents($temporaryPath, $json, LOCK_EX) === false || !rename($temporaryPath, $path)) {
            throw new RuntimeException('Não foi possível guardar os dados dos plantéis.');
        }
    } finally {
        if (is_file($temporaryPath)) unlink($temporaryPath);
    }
}

function readRosterDataFile(string $path): array {
    $json = file_get_contents($path);
    if ($json === false) {
        throw new RuntimeException('Não foi possível ler os dados dos plantéis.');
    }

    $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($data) || !isset($data['squads']) || !is_array($data['squads'])) {
        throw new RuntimeException('O ficheiro de plantéis não tem um formato válido.');
    }
    return $data;
}

$playersPath = dirname(__DIR__) . '/data/players.json';
$playersData = readRosterDataFile($playersPath);
$squads = $playersData['squads'] ?? [];
$action = $_POST['action'] ?? $_GET['action'] ?? 'list';
$squadId = trim((string)($_POST['squad'] ?? $_GET['squad'] ?? ''));
$id = trim((string)($_POST['player_id'] ?? $_GET['id'] ?? ''));
$msg = '';
$err = '';
$validSquadIds = array_column($squads, 'id');
$squadIndex = array_search($squadId, $validSquadIds, true);

if ($squadIndex === false && !empty($squads)) {
    $squadIndex = 0;
    $squadId = (string)$squads[0]['id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();

    if ($action === 'save_squad') {
        $name = trim($_POST['name'] ?? '');
        $competition = trim($_POST['competition'] ?? '');
        $coach = trim($_POST['coach'] ?? '');
        if ($squadIndex === false) {
            $err = 'Escalão não encontrado.';
        } elseif ($name === '' || mb_strlen($name, 'UTF-8') > 100 || mb_strlen($competition, 'UTF-8') > 160 || mb_strlen($coach, 'UTF-8') > 100) {
            $err = 'Indique um nome de escalão e mantenha os campos abaixo dos limites indicados.';
        } else {
            $playersData['squads'][$squadIndex]['name'] = $name;
            $playersData['squads'][$squadIndex]['competition'] = $competition;
            $playersData['squads'][$squadIndex]['coach'] = $coach;
            try {
                saveRosterDataFile($playersPath, $playersData);
                $msg = 'Dados do escalão atualizados.';
                $action = 'list';
            } catch (RuntimeException | JsonException $error) {
                $playersData = readRosterDataFile($playersPath);
                $err = 'Erro ao guardar o escalão: ' . $error->getMessage();
                $action = 'edit_squad';
            }
        }
        if ($err !== '') $action = $squadIndex !== false ? 'edit_squad' : 'list';
    } elseif ($action === 'save_player') {
        $playerIndex = null;
        if ($id !== '' && $squadIndex !== false) {
            foreach (($playersData['squads'][$squadIndex]['players'] ?? []) as $index => $candidate) {
                if ((string)($candidate['id'] ?? '') === $id) {
                    $playerIndex = $index;
                    break;
                }
            }
        }

        $name = trim($_POST['name'] ?? '');
        $position = trim($_POST['position'] ?? '');
        $nationality = strtoupper(trim($_POST['nationality'] ?? 'PT'));
        $numberRaw = trim($_POST['number'] ?? '0');
        $ageRaw = trim($_POST['age'] ?? '');
        $goalsRaw = trim($_POST['goals'] ?? '0');
        $assistsRaw = trim($_POST['assists'] ?? '0');
        $bio = trim($_POST['bio'] ?? '');
        $clubsRaw = str_replace(["\r\n", "\r"], "\n", trim($_POST['clubs'] ?? ''));
        $number = filter_var($numberRaw, FILTER_VALIDATE_INT);
        $age = $ageRaw === '' ? null : filter_var($ageRaw, FILTER_VALIDATE_INT);
        $goals = filter_var($goalsRaw, FILTER_VALIDATE_INT);
        $assists = filter_var($assistsRaw, FILTER_VALIDATE_INT);
        $allowedPositions = ['goalkeeper', 'defender', 'midfielder', 'forward', 'coach', 'staff'];

        if ($squadIndex === false) {
            $err = 'Escalão não encontrado.';
        } elseif ($id !== '' && $playerIndex === null) {
            $err = 'Jogador não encontrado neste escalão.';
        } elseif ($name === '' || mb_strlen($name, 'UTF-8') > 100) {
            $err = 'O nome é obrigatório e deve ter no máximo 100 caracteres.';
        } elseif (!in_array($position, $allowedPositions, true)) {
            $err = 'Selecione uma posição válida.';
        } elseif (!preg_match('/^[A-Z]{2}$/', $nationality)) {
            $err = 'A nacionalidade deve ser um código de duas letras, por exemplo PT.';
        } elseif ($number === false || $number < 0 || $number > 999
            || ($ageRaw !== '' && ($age === false || $age < 5 || $age > 99))
            || $goals === false || $goals < 0 || $goals > 1000
            || $assists === false || $assists < 0 || $assists > 1000) {
            $err = 'Revise o número, idade, golos e assistências.';
        } elseif (mb_strlen($bio, 'UTF-8') > 3000 || count(explode("\n", $clubsRaw)) > 30) {
            $err = 'A biografia ou o percurso excede o limite permitido.';
        } else {
            $existing = $playerIndex === null ? [] : $playersData['squads'][$squadIndex]['players'][$playerIndex];
            $photo = safePlayerPhotoPath((string)($_POST['photo'] ?? ($existing['photo'] ?? '')));
            $upload = $_FILES['photo_upload'] ?? null;
            if (is_array($upload) && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                try {
                    $photo = storePlayerPhotoUpload($upload);
                } catch (RuntimeException $error) {
                    $err = $error->getMessage();
                }
            }

            if ($err === '') {
                $clubs = array_values(array_filter(array_map('trim', explode("\n", $clubsRaw)), static fn(string $club): bool => $club !== ''));
                $playerIds = array_map(static fn(array $candidate): int => (int)($candidate['id'] ?? 0), $playersData['squads'][$squadIndex]['players'] ?? []);
                $player = array_merge($existing, [
                    'id' => $playerIndex === null
                        ? max([0, ...$playerIds]) + 1
                        : (int)$existing['id'],
                    'number' => $number,
                    'name' => $name,
                    'position' => $position,
                    'nationality' => $nationality,
                    'age' => $age,
                    'clubs' => $clubs,
                    'goals' => $goals,
                    'assists' => $assists,
                    'bio' => $bio,
                    'photo' => $photo,
                ]);

                if ($playerIndex === null) {
                    $playersData['squads'][$squadIndex]['players'][] = $player;
                } else {
                    $playersData['squads'][$squadIndex]['players'][$playerIndex] = $player;
                }
                try {
                    saveRosterDataFile($playersPath, $playersData);
                    $msg = $playerIndex === null ? 'Jogador adicionado ao plantel.' : 'Dados do jogador atualizados.';
                    $action = 'list';
                } catch (RuntimeException | JsonException $error) {
                    $playersData = readRosterDataFile($playersPath);
                    $err = 'Erro ao guardar o jogador: ' . $error->getMessage();
                    $action = $id === '' ? 'create' : 'edit';
                }
            }
        }
        if ($err !== '') {
            $action = $squadIndex === false ? 'list' : ($id === '' ? 'create' : 'edit');
        }
    } elseif ($action === 'delete_player') {
        $deleted = false;
        if ($squadIndex !== false) {
            foreach (($playersData['squads'][$squadIndex]['players'] ?? []) as $index => $player) {
                if ((string)($player['id'] ?? '') === $id) {
                    array_splice($playersData['squads'][$squadIndex]['players'], $index, 1);
                    $deleted = true;
                    break;
                }
            }
        }
        if ($deleted) {
            try {
                saveRosterDataFile($playersPath, $playersData);
                $msg = 'Jogador removido do plantel.';
            } catch (RuntimeException | JsonException $error) {
                $playersData = readRosterDataFile($playersPath);
                $err = 'Erro ao remover o jogador: ' . $error->getMessage();
            }
        } else {
            $err = 'Jogador não encontrado neste escalão.';
        }
        $action = 'list';
    }
}

$squads = $playersData['squads'] ?? [];
$squadIndex = array_search($squadId, array_column($squads, 'id'), true);
$selectedPlayer = null;
if ($action === 'edit' && $squadIndex !== false) {
    foreach (($squads[$squadIndex]['players'] ?? []) as $candidate) {
        if ((string)($candidate['id'] ?? '') === $id) {
            $selectedPlayer = $candidate;
            break;
        }
    }
    if (!$selectedPlayer) {
        $err = 'Jogador não encontrado.';
        $action = 'list';
    }
}
if ($action === 'edit_squad' && $squadIndex === false) {
    $err = 'Escalão não encontrado.';
    $action = 'list';
}

$formPlayer = $selectedPlayer ?? [
    'id' => '',
    'name' => '',
    'number' => 0,
    'position' => 'midfielder',
    'nationality' => 'PT',
    'age' => '',
    'goals' => 0,
    'assists' => 0,
    'clubs' => [],
    'bio' => '',
    'photo' => '',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_player') {
    $formPlayer = array_merge($formPlayer, $_POST);
}

$totalPlayers = array_sum(array_map(static fn(array $squad): int => count($squad['players'] ?? []), $squads));
$pageTitle = 'Gestão de Plantéis';
$activeNav = 'plantel';
include '_layout_head.php';
?>

<?php if ($msg): ?><div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<?php if ($action === 'list'): ?>
<div class="ph">
  <div>
    <div class="ph-title">Gestão de Plantéis</div>
    <div class="ph-sub"><?= count($squads) ?> escalões &middot; <?= $totalPlayers ?> atletas e equipa técnica</div>
  </div>
  <a href="?action=create&squad=<?= urlencode($squadId) ?>" class="btn btn-primary">+ Adicionar jogador</a>
</div>

<?php foreach ($squads as $squad): ?>
<div class="card roster-admin-card">
  <div class="card-head">
    <div>
      <div class="card-title"><?= htmlspecialchars($squad['name']) ?></div>
      <div class="f-hint"><?= htmlspecialchars($squad['competition'] ?? '') ?> &middot; <?= count($squad['players'] ?? []) ?> atletas/equipa técnica</div>
    </div>
    <div class="roster-admin-actions">
      <a href="?action=edit_squad&squad=<?= urlencode($squad['id']) ?>" class="btn btn-ghost btn-sm">Editar escalão</a>
      <a href="?action=create&squad=<?= urlencode($squad['id']) ?>" class="btn btn-primary btn-sm">+ Jogador</a>
    </div>
  </div>
  <details class="roster-admin-details" open>
    <summary>Ver jogadores e equipa técnica</summary>
    <div style="overflow-x:auto">
      <table class="tbl">
        <thead><tr><th>Foto</th><th>Nome</th><th>Posição</th><th>N.º</th><th>Ações</th></tr></thead>
        <tbody>
        <?php foreach (($squad['players'] ?? []) as $player): ?>
          <?php $photoPath = safePlayerPhotoPath((string)($player['photo'] ?? '')); ?>
          <tr>
            <td>
              <?php if ($photoPath !== ''): ?>
              <img class="roster-admin-photo" src="../<?= htmlspecialchars($photoPath) ?>" alt="">
              <?php else: ?>—<?php endif; ?>
            </td>
            <td><?= htmlspecialchars($player['name'] ?? '') ?></td>
            <td><?= positionLabel($player['position'] ?? '') ?></td>
            <td><?= (int)($player['number'] ?? 0) ?: '—' ?></td>
            <td>
              <div class="roster-admin-actions">
                <a href="?action=edit&squad=<?= urlencode($squad['id']) ?>&id=<?= urlencode((string)$player['id']) ?>" class="btn btn-ghost btn-xs">Editar</a>
                <form method="POST" action="plantel.php" data-confirm="Remover este jogador do plantel?">
                  <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="action" value="delete_player">
                  <input type="hidden" name="squad" value="<?= htmlspecialchars((string)$squad['id']) ?>">
                  <input type="hidden" name="player_id" value="<?= htmlspecialchars((string)$player['id']) ?>">
                  <button type="submit" class="btn btn-danger btn-xs">Remover</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </details>
</div>
<?php endforeach; ?>

<?php elseif ($action === 'edit_squad' && $squadIndex !== false): ?>
<?php $squad = $squads[$squadIndex]; ?>
<div class="ph">
  <div><div class="ph-title">Editar escalão</div><div class="ph-sub"><?= htmlspecialchars($squad['name']) ?></div></div>
  <a href="plantel.php" class="btn btn-ghost">← Voltar aos plantéis</a>
</div>
<div class="card"><div class="card-body">
  <form method="POST" action="plantel.php">
    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="action" value="save_squad">
    <input type="hidden" name="squad" value="<?= htmlspecialchars((string)$squad['id']) ?>">
    <div class="fg">
      <div class="f-group"><label class="f-label" for="name">Nome do escalão</label><input class="f-ctrl" id="name" name="name" maxlength="100" required value="<?= htmlspecialchars($_POST['name'] ?? $squad['name']) ?>"></div>
      <div class="f-group"><label class="f-label" for="competition">Competição/época</label><input class="f-ctrl" id="competition" name="competition" maxlength="160" value="<?= htmlspecialchars($_POST['competition'] ?? ($squad['competition'] ?? '')) ?>"></div>
      <div class="f-group"><label class="f-label" for="coach">Treinador/equipa técnica</label><input class="f-ctrl" id="coach" name="coach" maxlength="100" value="<?= htmlspecialchars($_POST['coach'] ?? ($squad['coach'] ?? '')) ?>"></div>
    </div>
    <div class="form-footer"><button class="btn btn-primary" type="submit">Guardar escalão</button><a href="plantel.php" class="btn btn-ghost">Cancelar</a></div>
  </form>
</div></div>

<?php elseif (in_array($action, ['create', 'edit'], true) && $squadIndex !== false): ?>
<?php
$squad = $squads[$squadIndex];
$isEditing = $action === 'edit';
$photoPath = safePlayerPhotoPath((string)($formPlayer['photo'] ?? ''));
$clubsValue = is_array($formPlayer['clubs'] ?? null) ? implode("\n", $formPlayer['clubs']) : (string)($formPlayer['clubs'] ?? '');
?>
<div class="ph">
  <div><div class="ph-title"><?= $isEditing ? 'Editar jogador' : 'Adicionar jogador' ?></div><div class="ph-sub"><?= htmlspecialchars($squad['name']) ?></div></div>
  <a href="plantel.php" class="btn btn-ghost">← Voltar aos plantéis</a>
</div>
<div class="card"><div class="card-body">
  <form method="POST" action="plantel.php" enctype="multipart/form-data">
    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="action" value="save_player">
    <input type="hidden" name="squad" value="<?= htmlspecialchars((string)$squad['id']) ?>">
    <input type="hidden" name="player_id" value="<?= htmlspecialchars((string)($formPlayer['id'] ?? '')) ?>">
    <input type="hidden" name="photo" value="<?= htmlspecialchars($photoPath) ?>">
    <div class="fg">
      <div class="f-group"><label class="f-label" for="name">Nome completo *</label><input class="f-ctrl" id="name" name="name" maxlength="100" required value="<?= htmlspecialchars((string)($formPlayer['name'] ?? '')) ?>"></div>
      <div class="f-group"><label class="f-label" for="position">Posição</label>
        <select class="f-ctrl" id="position" name="position">
          <?php foreach (['goalkeeper'=>'Guarda-Redes','defender'=>'Defesa','midfielder'=>'Médio','forward'=>'Avançado','coach'=>'Treinador','staff'=>'Equipa técnica'] as $value=>$label): ?>
          <option value="<?= $value ?>" <?= ($formPlayer['position'] ?? 'midfielder') === $value ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="f-group"><label class="f-label" for="number">Número da camisola</label><input class="f-ctrl" type="number" id="number" name="number" min="0" max="999" value="<?= (int)($formPlayer['number'] ?? 0) ?>"></div>
      <div class="f-group"><label class="f-label" for="nationality">Nacionalidade (código, ex. PT)</label><input class="f-ctrl" id="nationality" name="nationality" maxlength="2" pattern="[A-Za-z]{2}" value="<?= htmlspecialchars((string)($formPlayer['nationality'] ?? 'PT')) ?>"></div>
      <div class="f-group"><label class="f-label" for="age">Idade</label><input class="f-ctrl" type="number" id="age" name="age" min="5" max="99" value="<?= htmlspecialchars((string)($formPlayer['age'] ?? '')) ?>"></div>
      <div class="f-group"><label class="f-label" for="goals">Golos</label><input class="f-ctrl" type="number" id="goals" name="goals" min="0" max="1000" value="<?= (int)($formPlayer['goals'] ?? 0) ?>"></div>
      <div class="f-group"><label class="f-label" for="assists">Assistências</label><input class="f-ctrl" type="number" id="assists" name="assists" min="0" max="1000" value="<?= (int)($formPlayer['assists'] ?? 0) ?>"></div>
      <div class="f-group full"><label class="f-label" for="photo_upload">Fotografia</label><input class="f-ctrl" type="file" id="photo_upload" name="photo_upload" accept="image/jpeg,image/png,image/webp" data-image-preview-input><span class="f-hint">JPG, PNG ou WebP, até 5 MB. Se não escolher outra, mantém-se a foto atual.</span></div>
      <div class="f-group full"><img class="news-image-preview" src="<?= $photoPath !== '' ? '../' . htmlspecialchars($photoPath) : '../assets/images/player_silhouette.png' ?>" alt="Pré-visualização da fotografia" data-image-preview></div>
      <div class="f-group full"><label class="f-label" for="clubs">Percurso (um clube por linha)</label><textarea class="f-ctrl f-textarea" id="clubs" name="clubs" rows="4"><?= htmlspecialchars($clubsValue) ?></textarea></div>
      <div class="f-group full"><label class="f-label" for="bio">Biografia</label><textarea class="f-ctrl f-textarea" id="bio" name="bio" maxlength="3000" rows="4"><?= htmlspecialchars((string)($formPlayer['bio'] ?? '')) ?></textarea></div>
    </div>
    <div class="form-footer"><button class="btn btn-primary" type="submit"><?= $isEditing ? 'Guardar alterações' : 'Adicionar ao plantel' ?></button><a href="plantel.php" class="btn btn-ghost">Cancelar</a></div>
  </form>
</div></div>
<?php endif; ?>

<?php include '_layout_foot.php'; ?>
