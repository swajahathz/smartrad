import { useState } from 'react';

export default function ShowPassword({ inputId }) {
  const [visible, setVisible] = useState(false);

  const toggle = () => {
    const input = document.getElementById(inputId);
    if (input) {
      input.type = visible ? 'password' : 'text';
    }
    setVisible(!visible);
  };

  return (
    <button className="btn btn-light" type="button" onClick={toggle}>
      <i className={`ri-eye${visible ? '' : '-off'}-line align-middle`}></i>
    </button>
  );
}
