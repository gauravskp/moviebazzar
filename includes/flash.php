<?php
// Reusable flash include. Expects $flash = ['type'=>'success'|'error','message'=>'...']
if (!isset($flash)) $flash = null;
?>

<style>
  /* Reusable flash card styles (scoped to avoid conflicts) */
  .mb-flash-card{position:fixed;right:20px;top:20px;min-width:260px;max-width:420px;z-index:2000;border-radius:12px;padding:16px 18px;color:#111;box-shadow:0 8px 30px rgba(2,6,23,0.35);display:flex;gap:12px;align-items:center;font-family:'Poppins',sans-serif;transform:translateY(-10px);opacity:0;transition:transform .3s ease,opacity .3s ease}
  .mb-flash-card.show{transform:translateY(0);opacity:1}
  .mb-flash-card.success{background:linear-gradient(135deg,#d4f7e4,#a6f0c8)}
  .mb-flash-card.error{background:linear-gradient(135deg,#ffd6d6,#ffb3b3)}
  .mb-flash-card .mb-icon{font-size:20px}
  .mb-flash-card .mb-message{flex:1;font-size:14px}
  .mb-flash-card .mb-close{cursor:pointer;margin-left:8px;opacity:.7}
</style>

<?php if (!empty($flash)): ?>
  <div id="mbFlashCard" class="mb-flash-card <?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?> show" role="status" aria-live="polite">
    <div class="mb-icon"><?php echo $flash['type'] === 'success' ? '✅' : '⚠️'; ?></div>
    <div class="mb-message"><?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?></div>
    <div class="mb-close" onclick="mbHideFlash()">✕</div>
  </div>
  <script>
    function mbHideFlash(){const e=document.getElementById('mbFlashCard');if(!e)return;e.classList.remove('show');setTimeout(()=>e.remove(),350)}
    (function(){const f=<?php echo json_encode($flash ?: null);?>;if(!f)return;setTimeout(mbHideFlash,5000);})();
  </script>
<?php endif; ?>
