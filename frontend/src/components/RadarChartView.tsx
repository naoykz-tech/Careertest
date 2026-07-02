import {
  PolarAngleAxis,
  PolarGrid,
  PolarRadiusAxis,
  Radar,
  RadarChart,
  ResponsiveContainer,
} from 'recharts';
import { PARAM_LABELS, type Params } from '../types';

interface RadarChartViewProps {
  params: Params;
}

/** 5パラメータを5角形（レーダーチャート）で描画する */
export function RadarChartView({ params }: RadarChartViewProps) {
  const data = (Object.keys(PARAM_LABELS) as (keyof Params)[]).map((key) => ({
    label: PARAM_LABELS[key],
    value: params[key],
  }));

  const max = Math.max(...data.map((d) => d.value), 1);

  return (
    <div className="radar">
      <ResponsiveContainer width="100%" height={340}>
        <RadarChart data={data} outerRadius="72%">
          <PolarGrid />
          <PolarAngleAxis dataKey="label" tick={{ fontSize: 12 }} />
          <PolarRadiusAxis domain={[0, max]} tick={false} axisLine={false} />
          <Radar
            dataKey="value"
            stroke="#6366f1"
            fill="#6366f1"
            fillOpacity={0.5}
            isAnimationActive
          />
        </RadarChart>
      </ResponsiveContainer>
    </div>
  );
}
