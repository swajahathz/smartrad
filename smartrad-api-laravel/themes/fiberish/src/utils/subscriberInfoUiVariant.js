const STORAGE_KEY = 'fiberish-subscriber-info-ui';
const VALID = new Set(['smart', 'pro', 'design2', 'design3', 'design4', 'design5', 'design6']);

/** Variants: 'design6' (current default) | design5… | pro | smart */
export function getSubscriberInfoUiVariant() {
  try {
    const v = localStorage.getItem(STORAGE_KEY);
    return VALID.has(v) ? v : 'design6';
  } catch {
    return 'design6';
  }
}

export function setSubscriberInfoUiVariant(variant) {
  try {
    localStorage.setItem(STORAGE_KEY, VALID.has(variant) ? variant : 'design6');
  } catch {
    /* ignore */
  }
}
