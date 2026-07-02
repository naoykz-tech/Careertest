import { Navigate, useLocation, useNavigate } from 'react-router-dom';
import { OccupationResult } from '../components/OccupationResult';
import { RadarChartView } from '../components/RadarChartView';
import type { DiagnoseResult } from '../types';

export function ResultPage() {
  const navigate = useNavigate();
  const location = useLocation();
  const result = location.state as DiagnoseResult | null;

  // 直接アクセスなどで結果が無い場合はスタートへ戻す
  if (!result) {
    return <Navigate to="/" replace />;
  }

  return (
    <div className="result">
      <h1 className="result__title">診断結果</h1>
      <OccupationResult occupation={result.occupation} />
      <h2 className="result__subtitle">あなたの5つの強み</h2>
      <RadarChartView params={result.params} />
      <button type="button" className="button button--primary" onClick={() => navigate('/')}>
        もう一度診断する
      </button>
    </div>
  );
}
