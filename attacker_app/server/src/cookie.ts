export function getCookieValue(cookieStr: string, targetKey: string) {
  if (!cookieStr) return null;

  for (const part of cookieStr.split(';')) {
    const trimmed = part.trim();
    if (!trimmed) continue;

    const eqIndex = trimmed.indexOf('=');
    if (eqIndex === -1) continue;

    const key = trimmed.slice(0, eqIndex).trim();
    if (key === targetKey) {
      const rawValue = trimmed.slice(eqIndex + 1).trim();
      try {
        return decodeURIComponent(rawValue);
      } catch {
        return rawValue; // 若不是合法 URI 編碼則退回原字串
      }
    }
  }

  return null;
}
