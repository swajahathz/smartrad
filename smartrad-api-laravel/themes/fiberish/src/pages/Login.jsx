import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import ShowPassword from '../components/auth/ShowPassword';
import { theme } from '../config/theme';

export default function Login() {
  const [name, setName] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const { login, loading, isAuthenticated } = useAuth();
  const navigate = useNavigate();

  useEffect(() => {
    if (isAuthenticated) {
      navigate('/dashboard', { replace: true });
    }
  }, [isAuthenticated, navigate]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    const result = await login(name, password);
    if (result.success) {
      navigate('/dashboard');
    } else {
      setError(result.message);
    }
  };

  return (
    <div style={{ background: theme.loginGradient, minHeight: '100vh' }}>
      <div className="container">
        <div className="row justify-content-center align-items-center authentication authentication-basic h-100">
          <div className="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
            {error && (
              <div className="alert alert-danger">{error}</div>
            )}
            <div className="mb-4" style={{ textAlign: 'center' }}>
              <img src={theme.logo} alt="Fiberish" style={{ width: '200px' }} />
            </div>
            <form onSubmit={handleSubmit}>
              <div className="card custom-card">
                <div className="card-body p-5">
                  <p className="h5 fw-semibold mb-2 text-center">Sign In</p>
                  <div className="row gy-3">
                    <div className="col-xl-12">
                      <label htmlFor="signin-username" className="form-label text-default">Username</label>
                      <input
                        type="text"
                        name="name"
                        className="form-control form-control-lg"
                        id="signin-username"
                        placeholder="username"
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        required
                      />
                    </div>
                    <div className="col-xl-12 mb-2">
                      <label htmlFor="signin-password" className="form-label text-default d-block">Password</label>
                      <div className="input-group">
                        <input
                          name="password"
                          type="password"
                          className="form-control form-control-lg"
                          id="signin-password"
                          placeholder="password"
                          value={password}
                          onChange={(e) => setPassword(e.target.value)}
                          required
                        />
                        <ShowPassword inputId="signin-password" />
                      </div>
                      <div className="mt-2">
                        <div className="form-check">
                          <input className="form-check-input" type="checkbox" id="defaultCheck1" />
                          <label className="form-check-label text-muted fw-normal" htmlFor="defaultCheck1">
                            Remember password ?
                          </label>
                        </div>
                      </div>
                    </div>
                    <div className="col-xl-12 d-grid mt-2">
                      <button type="submit" className="btn btn-lg btn-primary" disabled={loading}>
                        {loading ? (
                          <span className="spinner-border spinner-border-sm me-2"></span>
                        ) : null}
                        Sign In
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  );
}
