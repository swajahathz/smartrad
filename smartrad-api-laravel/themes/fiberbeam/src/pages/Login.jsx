import { useState } from 'react';
import { login as apiLogin } from '../services/api';
import ShowPassword from '../components/auth/ShowPassword';
import { theme } from '../config/theme';

export default function Login() {
  const [name, setName] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setSuccess('');
    setLoading(true);

    try {
      const { data } = await apiLogin(name, password);
      if (data.status === 1) {
        setSuccess(`Login successful — Welcome ${data.user?.name || name}`);
      } else {
        setError(data.message || 'Login failed');
      }
    } catch (err) {
      setError(err.response?.data?.message || 'Invalid username or password');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div style={{ background: theme.loginGradient, minHeight: '100vh' }}>
      <div className="container">
        <div className="row justify-content-center align-items-center authentication authentication-basic h-100">
          <div className="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
            {error && <div className="alert alert-danger">{error}</div>}
            {success && <div className="alert alert-success">{success}</div>}
            <div className="mb-4" style={{ textAlign: 'center' }}>
              <img src={theme.logo} alt="FiberBeam" style={{ width: '280px' }} />
            </div>
            <form onSubmit={handleSubmit}>
              <div className="card custom-card">
                <div className="card-body p-5">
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
