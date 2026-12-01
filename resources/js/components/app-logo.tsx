import AppLogoIcon from './app-logo-icon';

export default function AppLogo() {
    return (
        <>
            <div className="flex aspect-square items-center justify-center rounded-md text-primary">
                <AppLogoIcon className="size-10" />
            </div>
            <div className="ml-1 grid flex-1 text-left text-sm">
                <span className="mb-0.5 truncate leading-tight font-semibold">
                    E-Learning
                </span>
                <span className="text-xs text-muted-foreground">
                    QuestClass Academy
                </span>
            </div>
        </>
    );
}
