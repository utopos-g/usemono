<?php
///
/// @brief リスト捜査
///
declare(strict_types=1);

/**
 * C# の List<T>.Find 相当:
 * 最初に条件を満たした要素を返す。なければ null。
 *
 * @param array    $list
 * @param callable $predicate function ($item): bool
 * @return mixed|null
 */
function listFind(array $list, callable $predicate)
{
    foreach ($list as $item) {
        if ($predicate($item)) {
            return $item;
        }
    }
    return null;
}

/**
 * C# の List<T>.FindIndex 相当:
 * 最初に条件を満たした要素のインデックスを返す。なければ -1。
 *
 * @param array    $list
 * @param callable $predicate function ($item): bool
 * @return int
 */
function listFindIndex(array $list, callable $predicate): int
{
    foreach ($list as $index => $item) {
        if ($predicate($item)) {
            return $index;
        }
    }
    return -1;
}

/**
 * C# の List<T>.FindLast 相当:
 * 最後に条件を満たした要素を返す。なければ null。
 *
 * @param array    $list
 * @param callable $predicate function ($item): bool
 * @return mixed|null
 */
function listFindLast(array $list, callable $predicate)
{
    for ($i = count($list) - 1; $i >= 0; $i--) {
        if ($predicate($list[$i])) {
            return $list[$i];
        }
    }
    return null;
}

/**
 * C# の List<T>.Exists 相当:
 * 条件を満たす要素が一つでもあれば true。
 *
 * @param array    $list
 * @param callable $predicate function ($item): bool
 * @return bool
 */
function listExists(array $list, callable $predicate): bool
{
    foreach ($list as $item) {
        if ($predicate($item)) {
            return true;
        }
    }
    return false;
}

/**
 * C# の List<T>.FindAll 相当:
 * 条件を満たした要素をすべて配列で返す。
 *
 * @param array    $list
 * @param callable $predicate function ($item): bool
 * @return array
 */
function listFindAll(array $list, callable $predicate): array
{
    $result = [];
    foreach ($list as $item) {
        if ($predicate($item)) {
            $result[] = $item;
        }
    }
    return $result;
}

/**
 * 一致した要素をひとつ削除
 * @param array $list
 * @param callable $predicate
 * @return void
 */
function listRemove(array $list, callable $predicate): array
{
    $index = listFindIndex($list, $predicate);
    //削除実行
    unset($list[$index]);
    //indexを詰める
    return array_values($list);
}