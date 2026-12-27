import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { resolve } from 'node:path';
import { resolvePhpExecutable } from '../../tools/php-runtime.mjs';

const root = resolve(import.meta.dirname, '../..');

const runtime = resolve(
  root,
  'tests/runtime/update-sequence-persistence-guard.php'
);

test('update sequence persistence failure rejects uncached updates and permits recovery', () => {
  const result = spawnSync(
    resolvePhpExecutable(),
    [runtime],
    {
      encoding: 'utf8',
      cwd: root,
      timeout: 60000,
      windowsHide: true,
    }
  );

  assert.ifError(result.error);
  assert.equal(result.status, 0, result.stderr);
  assert.equal(result.stderr, '');

  const expected = [
    'UPDATE_NORMAL_CONTROLS=13/13_PASS',
    'PERSISTENCE_FAILURE_SIMULATION=PASS',
    'UPDATE_PERSISTENCE_FAILURE_GUARD=PASS',
    'UPDATE_OFFERED_WITHOUT_PERSISTENCE=NO',
    'CACHE_CREATED_WITHOUT_PERSISTENCE=NO',
    'FAILED_PERSISTENCE_STATE_UNCHANGED=PASS',
    'FAILED_PERSISTENCE_NO_CACHE=PASS',
    'PERSISTENCE_RECOVERY_RETRY_ACCEPTANCE=PASS',
    'POST_RECOVERY_LOWER_SEQUENCE_REJECTION=PASS',
    'CANDIDATE_RUNTIME_CONTROLS=17/17_PASS',
    'CANDIDATE_PERSISTENCE_GUARD=VERIFIED',
    'WORDPRESS_PERSISTENT_WRITES=0',
    'NETWORK_TRANSPORT=STUB_ONLY',
  ];

  const lines = result.stdout.trim().split(/\r?\n/);

  for (const control of expected) {
    assert.ok(
      lines.includes(control),
      `Missing runtime control: ${control}`
    );
  }
});