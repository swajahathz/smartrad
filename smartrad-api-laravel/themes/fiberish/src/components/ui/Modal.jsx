import { useEffect } from 'react';

export default function Modal({
  show,
  onClose,
  title,
  children,
  size = '',
  footer,
  hideHeader = false,
  bodyClassName = '',
  contentClassName = '',
}) {
  useEffect(() => {
    if (!show) return undefined;
    const prev = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    const onKey = (e) => {
      if (e.key === 'Escape') onClose?.();
    };
    window.addEventListener('keydown', onKey);
    return () => {
      document.body.style.overflow = prev;
      window.removeEventListener('keydown', onKey);
    };
  }, [show, onClose]);

  if (!show) return null;

  return (
    <>
      <div className="modal fade show d-block" tabIndex="-1" role="dialog">
        <div className={`modal-dialog ${size}`}>
          <div className={`modal-content ${contentClassName}`.trim()}>
            {!hideHeader && (
              <div className="modal-header">
                <h6 className="modal-title">{title}</h6>
                <button type="button" className="btn-close" onClick={onClose} aria-label="Close" />
              </div>
            )}
            <div className={`modal-body ${bodyClassName}`.trim()}>{children}</div>
            {footer && <div className="modal-footer">{footer}</div>}
          </div>
        </div>
      </div>
      <div className="modal-backdrop fade show" onClick={onClose} />
    </>
  );
}
