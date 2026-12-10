"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Tribe Planner': 'Soulmask entry called Tribe Planner.',
    'Map Markers': 'Soulmask entry called Map Markers.',
    'Boss Checklist': 'Boss Checklist for Soulmask.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# 3nn3-744b
