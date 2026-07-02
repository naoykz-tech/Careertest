import { useNavigate } from 'react-router-dom';

export function StartPage() {
  const navigate = useNavigate();

  return (
    <div className="start">
      <h1 className="start__title">キャリア診断</h1>
      <p className="start__lead">
        10個の質問に答えると、あなたの5つの強みと
        <br />
        おすすめの職業がわかります。
      </p>
      <button type="button" className="button button--primary" onClick={() => navigate('/quiz')}>
        診断をはじめる
      </button>
    </div>
  );
}
