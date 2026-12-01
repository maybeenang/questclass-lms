import {
    BookOpen,
    Calculator,
    FlaskConical,
    Globe,
    GraduationCap,
    Palette,
} from 'lucide-react';

export const pastelColors = [
    'bg-violet-900',
    'bg-indigo-900',
    'bg-fuchsia-900',
    'bg-slate-800',
    'bg-rose-900',
    'bg-stone-800',
];

export const textColors = [
    'text-violet-800',
    'text-indigo-800',
    'text-fuchsia-800',
    'text-slate-800',
    'text-rose-800',
    'text-stone-800',
];

export const opcityColors = [
    'bg-violet-900/50',
    'bg-indigo-900/50',
    'bg-fuchsia-900/50',
    'bg-slate-800/50',
    'bg-rose-900/50',
    'bg-stone-800/50',
];

export const cardIcons = [
    GraduationCap,
    BookOpen,
    Calculator,
    FlaskConical,
    Globe,
    Palette,
];

export const getRandomCardAppearance = (id: number) => {
    const colorIndex = id % pastelColors.length;
    const iconIndex = id % cardIcons.length;

    return {
        color: pastelColors[colorIndex],
        Icon: cardIcons[iconIndex],
        textColor: textColors[colorIndex],
        opcityColor: opcityColors[colorIndex],
    };
};
