import type { Occupation } from '../types';

interface OccupationResultProps {
  occupation: Occupation;
}

export function OccupationResult({ occupation }: OccupationResultProps) {
  return (
    <div className="occupation">
      <p className="occupation__lead">あなたにおすすめの職業は</p>
      <p className="occupation__name">{occupation.name}</p>
      <p className="occupation__description">{occupation.description}</p>
    </div>
  );
}
