import React from 'react';

import type { TagType } from '@masilia-admin-kit/ids';
import { Alert, IconButton, IconSvg, Notice, TableHeader } from '@masilia-admin-kit';
import { Tag } from '@masilia-admin-kit/ids';
import type { EngineSummary } from '../providers';

const STATE_LABEL: Record<EngineSummary['state'], string> = {
    online: 'Online',
    offline: 'Offline',
    not_configured: 'Not configured',
    unknown: 'Checking…',
};

const STATE_TAG: Record<EngineSummary['state'], TagType> = {
    online: 'success',
    offline: 'error',
    not_configured: 'warning',
    unknown: 'neutral',
};

interface EngineBannerProps {
    summary: EngineSummary;
    siteaccess: string;
    onRefresh: () => void;
    checking?: boolean;
}

/**
 * What answers on the current siteaccess right now, and what to do when nothing does.
 */
export function EngineBanner({ summary, siteaccess, onRefresh, checking = false }: EngineBannerProps): React.ReactElement {
    const answer = (active: EngineSummary['chat']): string => (active !== null ? `${active.provider.name} / ${active.model.name}` : 'None');

    return (
        <section aria-label="AI engine status">
            <TableHeader
                plain
                headline="AI engine"
                notice={`Siteaccess: ${siteaccess} · Chat: ${answer(summary.chat)} · Image: ${answer(summary.image)}`}
                actions={(
                    <>
                        <span role="status"><Tag type={checking ? 'neutral' : STATE_TAG[summary.state]} size="small">{checking ? STATE_LABEL.unknown : STATE_LABEL[summary.state]}</Tag></span>
                        <IconButton icon="arrows-reload" label={checking ? 'Checking…' : 'Check again'} busy={checking} onClick={onRefresh} />
                    </>
                )}
            />
            {summary.state === 'offline' && summary.message !== '' ? <Alert type="error" title={summary.message} /> : null}
            {summary.guidance !== null ? <Notice>{summary.guidance}</Notice> : null}
        </section>
    );
}

export function StatusIcon({ ok }: { ok: boolean }): React.ReactElement {
    return <IconSvg name={ok ? 'check-circle' : 'alert-error'} size="small" />;
}
